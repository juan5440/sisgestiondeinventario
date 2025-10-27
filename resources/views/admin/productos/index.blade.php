@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <nav aria-label="breadcrumb" style="font-size: 18pt">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/admin/productos') }}">Productos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Listado de Productos</li>
        </ol>
    </nav>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
              <div class="card-header">
                <h3 class="card-title"><b>Listado de Productos</b></h3>

                <div class="card-tools">
                  <a class="btn btn-primary btn-sm" href="{{ url('/admin/productos/create') }}" class="btn btn-primary btn-sm">Crear nuevo</a>
                </div>
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive" style="display: block;">
                <table id="example1" class="table table-bordered table-striped table-hover table-sm">
                  <thead>
                  <tr>
                    <th>Nro</th>
                    <th>Categoría</th>
                    <th>Codigo</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Imagen</th>
                    <th>Pre_compra</th>
                    <th>Pre_venta</th>
                    <th>stock_min</th>
                    <th>stock_max</th>
                    <th>Unidad medida</th>
                    <th>Estado</th>
                    <th class="no-imprimir">Acciones</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach ($productos as $producto)
                        <tr>
                            <td>{{ $loop->iteration}}</td>
                            <td>{{ $producto->categoria->nombre }}</td>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{!! $producto->descripcion !!}</td>
                            <td style="text-align: center">
                                    <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->imagen }}" class="img-thumbnail" width="100px" height="150px" >
                                </td>
                            <td>{{ $producto->precio_compra }}</td>
                            <td>{{ $producto->precio_venta }}</td>
                            <td>{{ $producto->stock_minimo }}</td>
                            <td>{{ $producto->stock_maximo }}</td>
                            <td>{{ $producto->unidad_medida }}</td>
                            <td style="text-align: center">
                                @if ($producto->estado == '1')
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </td>
                            <td class="no-imprimir">
                                <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                    <a class="btn btn-info" href="{{ url('admin/productos/'.$producto->id) }}"><i class="fas fa-eye"></i></a>
                                    <a class="btn btn-warning" href="{{ url('admin/productos/'.$producto->id.'/edit') }}" class="btn btn-primary btn-sm"><i class="fas fa-edit "></i></a>
                                    <form action="{{url('admin/productos/'.$producto->id)}}" id="miformulario{{ $producto->id }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-danger" onclick="preguntar{{ $producto->id }}(event)">
                                            <i class="fas fa-trash-alt"></i></button>
                                    </form>
                                    <script>
                                        function preguntar{{ $producto->id }}(event) {
                                            event.preventDefault();
                                            Swal.fire({
                                                title: 'Estas seguro?',
                                                text: "No podras revertir esto!",
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Si, eliminar!',
                                                denyButtonText:'No, cancelar',
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    
                                                    document.getElementById('miformulario{{ $producto->id }}').submit();
                                                
                                                }
                                            });
                                        }
                                    </script>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
    <style>
    /* Fondo transparente y sin borde en el contenedor */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: center; /* Centrar los botones */
        gap: 10px; /* Espaciado entre botones */
        margin-bottom: 15px; /* Separar botones de la tabla */
    }

    /* Estilo personalizado para los botones */
    #example1_wrapper .btn {
        color: #fff; /* Color del texto en blanco */
        border-radius: 4px; /* Bordes redondeados */
        padding: 5px 15px; /* Espaciado interno */
        font-size: 14px; /* TamaÃ±o de fuente */
    }

    /* Colores por tipo de botÃ³n */
    .btn-danger { background-color: #dc3545; border: none; }
    .btn-success { background-color: #28a745; border: none; }
    .btn-info { background-color: #17a2b8; border: none; }
    .btn-warning { background-color: #ffc107; color: #212529; border: none; }
    .btn-default { background-color: #6e7176; color: #212529; border: none; }
</style>
@stop

@section('js')
    <script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Productos",
                "infoEmpty": "Mostrando 0 a 0 de 0 Productos",
                "infoFiltered": "(Filtrado de _MAX_ total Productos)",
                "lengthMenu": "Mostrar _MENU_ Productos",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            buttons: [
                { text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-default' },
                { text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-danger' },
                { text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-info' },
                { text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-success' },
                {
                    text: '<i class="fas fa-print"></i> IMPRIMIR',
                    extend: 'print',
                    className: 'btn btn-warning',
                    exportOptions: {
                        columns: ':not(.no-imprimir)' // Excluye columnas con esta clase
                    }
                }
            ]
        }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
    });
</script>

@stop