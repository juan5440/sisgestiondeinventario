<?php
namespace App\Livewire\Admin\Compras;

use App\Models\Compra;
use App\Models\Lote;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ItemsCompra extends Component
{
    public Compra $compra;

    public $productoId;

    public $cantidad = 1;

    public $precioUnitario;

    public $precioCompra;

    public $precioVenta;

    public $fechaVencimiento;

    public $codigoLote;

    public $productos;
    public $totalCompra;

    public $prueva;

    //este componente se ejecuta cuando el componente se carga iniicialmente
    public function mount(Compra $compra)
    {
        $this->compra    = $compra;
        $this->productos = Producto::all(); // Cargar todos los productos
        $this->cargarDatos();
    }

    public function cargarDatos()
    {
        $this->compra->load('detalles.producto', 'detalles.lote');
        $this->totalCompra = $this->compra->detalles->sum('subtotal');

        //reiniciar los campos del formulario
        $this->reset(['productoId', 'cantidad', 'precioCompra', 'precioVenta', 'fechaVencimiento', 'codigoLote', 'precioUnitario', 'prueva']);
        $this->cantidad = 1;

    }

    protected $rules = [
        'productoId'       => 'required',
        'codigoLote'       => 'required',
        'cantidad'         => 'required',
        'precioCompra'     => 'required',
        'precioVenta'      => 'required',
        'fechaVencimiento' => 'required',

    ];

    public function updatedproductoId()
    {
        $producto = Producto::find($this->productoId);
        if ($producto) {
            $this->precioCompra = $producto->precio_compra;
            $this->precioVenta  = $producto->precio_venta;
        } else {
            $this->reset(['precioCompra', 'precioVenta']);
        }
    }

    public function agregarItems()
    {
        $this->validate();

        DB::beginTransaction();
        try {
            $producto = Producto::find($this->productoId); //buscar el producto
            $loteId   = null;                              //inicializar el id del lote

            //creacion del lote
            $lote = Lote::create([
                'proveedor_id'      => $this->compra->proveedor_id,
                'productos_id'      => $producto->id,
                'codigo_lote'       => $this->codigoLote,
                'fecha_ingreso'     => now()->toDateString(),
                'fecha_vencimiento' => $this->fechaVencimiento,
                'cantidad_inicial'  => 0,
                'cantidad_actual'   => 0,
                'precio_compra'     => $this->precioCompra,
                'precio_venta'      => $this->precioVenta,
                'estado'            => true,
            ]);
            $loteId = $lote->id;

            //agregar el detalle a la compra
            $this->compra->detalles()->create([
                'productos_id'    => $producto->id,
                'lotes_id'        => $loteId,
                'cantidad'        => $this->cantidad,
                'precio_unitario' => $this->precioUnitario ?? $this->precioCompra, //si no se ingresa un precio unitario, se toma el precio de compra por defecto
                'subtotal'        => $this->cantidad * ($this->precioUnitario ?? $this->precioCompra),

            ]);

            //recalcular el total de la compra y guardarlo
            $this->compra->total = $this->compra->detalles->sum('subtotal');
            $this->compra->save();

            DB::commit();
            $this->cargarDatos();

            $this->dispatch(
                'mostrar-alerta',
                icon: 'success',
                mensaje: 'Producto agregado a la compra con exito'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            dd('mostrar-alerta', icon: 'error', mensaje: 'Error al agregar el item: ' . $e->getMessage());

        }
    }

    public function render()
    {
        return view('livewire.admin.compras.items-compra', [
            'productos' => Producto::where('estado', 1)->get(), //que en el select aparezca Solo productos activos para poder agregarlos a la compra
            
        ]);
    }

    public function prueba()
    {
        $this->dispatch(
            'mostrar-alerta',
            icon: 'success',
            mensaje: 'desde el componente'
        );
        $this->cantidad = $this->cantidad + 0;
        // No assignment needed here
    }

    public function load()
    {
        // Aquí pones la lógica de carga, por ejemplo:
        // cargar productos, inicializar datos, etc.
        // Ejemplo:
        // $this->productos = Producto::all();
    }

    public function eliminarItem($detalleId)
    {
        DB::beginTransaction();
        try {
            $detalle = $this->compra->detalles()->find($detalleId);
            $detalle->delete(); // Eliminar el detalle de la compra

            $lote = $detalle->lote; // Obtener el lote asociado al detalle
            $detalle->lote->delete();

            //recalcular el total de la compra y guardarlo
            $this->compra->total = $this->compra->detalles->sum('subtotal');
            $this->compra->save();

            DB::commit();

            $this->cargarDatos();

            $this->dispatch(
                'mostrar-alerta',
                icon: 'success',
                mensaje: 'Se ha eliminado de la compra con exito'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            dd('mostrar-alerta', icon: 'error', mensaje: 'Error al eliminar el item: ' . $e->getMessage());

        }
    }

}
