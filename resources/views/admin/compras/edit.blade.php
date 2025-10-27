@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<nav aria-label="breadcrumb" style="font-size: 18pt">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/admin/productos') }}">Compra</a></li>
        <li class="breadcrumb-item active" aria-current="page">Compra Nro {{ $compra->id}}</li>
    </ol>
</nav>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12" style="margin: auto">
        <div class="card  card-info">
            <div class="card-header">
                <h3 class="card-title"><b>Comopra creada | Paso 1</b></h3>


                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body" style="display: block;">

                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="proveedor_id">Proveedor <sup class="text-danger">(*)</sup></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-users"></i></span>
                                        </div>
                                        <input type="text" class="form-control"
                                            value="{{ $compra->proveedor->nombre }} | {{ $compra->proveedor->empresa }}"
                                            name="proveedor_id" id="proveedor_id" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="fecha">Fecha de Compra</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                        <input type="text" class="form-control" value="{{ $compra->fecha }}"
                                            name="fecha" id="fecha" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="observaciones">Observaciones</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-clipboard"></i></span>
                                        </div>
                                        <input type="text" class="form-control" value="{{ $compra->observaciones }}"
                                            name="observaciones" id="observaciones" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="estado">Estado de Compra</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-check"></i></span>
                                        </div>
                                        <input type="text" class="form-control" value="{{ $compra->estado }}"
                                            name="estado" id="estado" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <hr>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
<div class="row">
    <div class="col-md-12" style="margin: auto">
        <div class="card  card-primary">
            <div class="card-header">
                <h3 class="card-title"><b> Paso 2 | Agregar Productos</b></h3>


                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body" style="display: block;">
                
                <livewire:admin.compras.items-compra :compra="$compra" />


            </div>
            <hr>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>


@stop

@section('css')
{{-- Add here extra stylesheets --}}
{{--
<link rel="stylesheet" href="/css/admin_custom.css"> --}}
<style>
    .select2-container .select2-selection--single {
        height: 36px !important;
    }
</style>
@livewireStyles


@stop

@section('js')

@livewireScripts


@stop