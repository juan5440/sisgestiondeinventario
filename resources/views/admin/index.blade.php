@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>admin</p>
    <hr>

    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/sucursales') }}" class="info-box-icon">
                    <span class="info-box-icon bg-info">
                    <img src="{{url('/img/edificio.gif')}}" alt="">
                </span>
                </a>

              <div class="info-box-content">
                <span class="info-box-text"><b>Sucursales</b></span>
                <span class="info-box-number">{{ $total_sucursales }}</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>

          <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/categorias') }}" class="info-box-icon">
                    <span class="info-box-icon bg-info">
                    <img src="{{url('/img/paleta.gif')}}" alt="">
                </span>
                </a>

              <div class="info-box-content">
                <span class="info-box-text"><b>Categorías</b></span>
                <span class="info-box-number">{{ $total_categorias }}</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>

          <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/productos') }}" class="info-box-icon">
                    <span class="info-box-icon bg-info">
                    <img src="{{url('/img/cesta-de-la-compra.gif')}}" alt="">
                </span>
                </a>

              <div class="info-box-content">
                <span class="info-box-text"><b>Productos</b></span>
                <span class="info-box-number">{{ $total_productos }}</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>

          <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box">
                <a href="{{ url('/admin/proveedores') }}" class="info-box-icon">
                    <span class="info-box-icon bg-info">
                    <img src="{{url('/img/camion.gif')}}" alt="">
                </span>
                </a>

              <div class="info-box-content">
                <span class="info-box-text"><b>Proveedores</b></span>
                <span class="info-box-number">{{ $total_proveedores }}</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
    </div>
    
@stop

@section('css')
    {{-- Add here extra stylesheets --}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    <script> console.log("Hi, I'm using the Laravel-AdminLTE package!"); </script>
@stop