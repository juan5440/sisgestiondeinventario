@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <nav aria-label="breadcrumb" style="font-size: 18pt">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/admin/productos') }}">Productos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detalle del Producto</li>
        </ol>
    </nav>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12" style="margin: auto">
            <div class="card  card-info">
              <div class="card-header">
                <h3 class="card-title"><b>Datos registrados del Producto</b></h3>

                
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                
                    @csrf 

                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="nombre">Categoría del producto </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                            </div>
                                            <input type="text" name="categoria" id="categoria" value="{{ old('categoria', $producto->categoria->nombre) }}" class="form-control" readonly>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                    <label for="codigo">Codigo</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="codigo" id="codigo" value="{{ old('codigo', $producto->codigo) }}" readonly>
                                    </div>
                                </div>
                                    </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="nombre">Nombre de producto</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                                                </div>
                                                <input type="text" class="form-control" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" readonly>
                                            </div>
                                           
                                    </div>
                            </div>
                            <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="descripcion">Descripción del producto</label>
                                            <div class="editor-wrapper">
                                                <p>{!! $producto->descripcion !!}</p>
                                            </div>
                                        </div>
                                    </div>
                                 </div>
                            <div class="row">
                                <div class="col-md-12">
                                <div class="row">
                                <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="precio_compra">Precio Compra</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" value="{{ old('precio_compra', $producto->precio_compra) }}" name="precio_compra" id="precio_compra" readonly>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="precio_venta">Precio Venta</label>
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" value="{{ old('precio_venta', $producto->precio_venta) }}" name="precio_venta" id="precio_venta" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="stock_minimo">Stock Mínimo</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-arrow-down"></i></span>
                                                </div>
                                                <input type="number" class="form-control" value="{{ old('stock_minimo', $producto->stock_minimo) }}" name="stock_minimo" id="stock_minimo" required readonly>
                                            </div>
                                            @error('stock_minimo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="stock_maximo">Stock Máximo</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-arrow-up"></i></span>
                                                </div>
                                                <input type="number" class="form-control" value="{{ old('stock_maximo', $producto->stock_maximo) }}" name="stock_maximo" id="stock_maximo" required readonly>
                                            </div>
                                            @error('stock_maximo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="unidad_medida">Unidad Medida</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-balance-scale"></i></span>
                                                </div>
                                                <select name="unidad_medida" id="unidad_medida" class="form-control" required readonly>
                                                    <option value="{{ $producto->unidad_medida }}">{{ $producto->unidad_medida }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="activa">Estado</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                                </div>
                                                <select name="estado" id="estado" class="form-control" required readonly>
                                                    <option value="{{ $producto->estado }}">{{ $producto->estado == 1 ? 'Activo' : 'Inactivo' }}</option>
                                                </select>
                                            </div>
                                        </div> 
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="imagen">Imagen del producto <sup class="text-danger">(*)</sup></label>
                                
                            </div>
                            <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->imagen }}" class="img-thumbnail" width="100%" height="auto">
                        </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <a href="{{ url('/admin/productos') }}" class="btn btn-success btn-block"> <i class="fas fa-reply"></i> Regresar </a>
                            </div>
                        </div>
                    </div>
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

  
@stop

@section('js')


@stop