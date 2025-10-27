<div>
    <div class="row">
        <!-- COLUMNA IZQUIERDA: Formulario -->
        <div class="col-md-4">
            <!-- SELECT PRODUCTO (100% width) -->
            <div class="form-group">
                <label for="productoId">Producto <sup class="text-danger">(*)</sup></label>
                <div class="input-group mb-3">
                    <select name="productoId" id="productoId" wire:model.live="productoId" class="form-control select2">
                        <option value="">Seleccione un producto</option>
                        @foreach($productos->where('estado', 1) as $producto)
                            <option value="{{ $producto->id }}">
                                {{ $producto->nombre }} | {{ $producto->codigo }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('productoId')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <!-- RESTO DEL FORMULARIO EN 2 COLUMNAS -->
            <div class="row">
                <!-- COLUMNA 1 -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="lote">Lote <sup class="text-danger">(*)</sup></label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-box"></i></span>
                            </div>
                            <input type="text" wire:model="codigoLote" class="form-control" name="lote" id="lote"
                                placeholder="Ingrese el lote">
                        </div>
                        @error('codigoLote')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- COLUMNA 2 -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="cantidad">Cantidad <sup class="text-danger">(*)</sup></label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-boxes"></i></span>
                            </div>
                            <input type="number" wire:model="cantidad" class="form-control" name="cantidad"
                                id="cantidad">
                        </div>
                        @error('cantidad')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- COLUMNA 1 -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="precioCompra">Precio Compra(Untario) <sup class="text-danger">(*)</sup></label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                            </div>
                            <input type="number" wire:model="precioCompra" placeholder="0.00" class="form-control"
                                name="precioCompra" id="precioCompra">
                        </div>
                        @error('precioCompra')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-6">
                    <div class="form-group">
                        <label for="precioVenta">Precio Venta <sup class="text-danger">(*)</sup></label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                            </div>
                            <input type="number" wire:model="precioVenta" placeholder="0.00" class="form-control"
                                name="precioVenta" id="precioVenta">
                        </div>
                        @error('precioVenta')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <!-- COLUMNA 2 -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="fecha_vencimiento">Fecha de vencimiento <sup class="text-danger">(*)</sup></label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            <input type="date" wire:model="fechaVencimiento" class="form-control"
                                name="fecha_vencimiento" id="fecha_vencimiento">
                        </div>
                        @error('fechaVencimiento')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div> <!-- ./row interna -->

            <!-- BOTÓN AGREGAR (centrado, 100% width) -->
            <div class="form-group mt-3">
                <button class="btn btn-primary btn-block" wire:click="agregarItems">Agregar</button>
            </div>

            <!-- ALERTA SWEET ALERT -->
            <div x-data x-on:mostrar-alerta.window="
                swal.fire({
                    icon: $event.detail.icon,
                    title: $event.detail.mensaje,
                    showConfirmButton: false,
                    timer: 2000,
                })">
            </div>
        </div>

        <!-- COLUMNA DERECHA: Tabla -->
        <div class="col-md-8">
            @if ($compra->detalles->count() > 0)
                <h4 style="text-align: center;"><b>Detalle de la compra</b></h4>
                <br>
                <table id="example" class="table table-striped table-bordered table-hover table-sm">
                    <thead>
                        <tr>
                            <th>Nro</th>
                            <th>Producto</th>
                            <th>Lote</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario(Compra)</th>
                            <th>SubTotal</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compra->detalles as $detalle)
                            <tr>
                                <td style="text-align: center;">{{ $loop->iteration }}</td>
                                <td>{{ $detalle->producto->nombre }}</td>
                                <td>{{ $detalle->lote->codigo_lote }}</td>
                                <td>{{ $detalle->cantidad }}</td>
                                <td>{{ $detalle->precio_unitario }}</td>
                                <td>{{ $detalle->subtotal }}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" wire:click="eliminarItem({{ $detalle->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr class="mt-2">
                <h4>
                    <b>Total de la compra: <i class="fas fa-dollar-sign" style="font-size: 0.8em;"></i></b>
                    {{ number_format($totalCompra, 2, '.', ',') }}
                </h4>
            @else
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    No hay productos agregados a la compra.
                </div>
            @endif
        </div>
    </div>
</div>