@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <nav aria-label="breadcrumb" style="font-size: 18pt">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/admin/productos') }}">Productos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Creación de Productos</li>
        </ol>
    </nav>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12" style="margin: auto">
            <div class="card  card-primary">
              <div class="card-header">
                <h3 class="card-title"><b>Llene los campos del formulario</b></h3>

                
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                <form action=" {{ url('/admin/productos/create') }}" method="POST" enctype="multipart/form-data">
                    @csrf 

                    <div class="row">
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-4">
                                   <div class="form-group">
                                        <label for="nombre">Categoría del producto <sup class="text-danger">(*)</sup></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                            </div>
                                            <select class="form-control" name="categoria_id" id="categoria_id" required>
                                                <option value="">Seleccione una categoría</option>
                                                @foreach ($categorias as $categoria)
                                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('categoria_id')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                    <label for="codigo">Codigo<sup class="text-danger">(*)</sup></label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                        </div>
                                        <input type="text" class="form-control" value="{{ old('codigo') }}" name="codigo" id="codigo" required placeholder="Ingrese el codigo del producto">
                                    </div>
                                    @error('codigo')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                                    </div>
                                     <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="nombre">Nombre de producto <sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-box"></i></span>
                                                </div>
                                                <input type="text" class="form-control" value="{{ old('nombre') }}" name="nombre" id="nombre" required placeholder="Ingrese el nombre del producto">
                                            </div>
                                            @error('nombre')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                            </div>
                            <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="descripcion">Descripción del producto<sup class="text-danger">(*)</sup></label>
                                            <div class="editor-wrapper">
                                                <textarea id="descripcion" name="descripcion"></textarea>
                                            </div>
                                            @error('descripcion')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                 </div>
                            <div class="row">
                                <div class="col-md-12">
                                <div class="row">
                                <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="precio_compra">Precio Compra<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" value="{{ old('precio_compra') }}" name="precio_compra" id="precio_compra" required >
                                            </div>
                                            @error('precio_compra')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="precio_venta">Precio Venta<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-money-bill-alt"></i></span>
                                                </div>
                                                <input type="number" step="0.01" class="form-control" value="{{ old('precio_venta') }}" name="precio_venta" id="precio_venta" required >
                                            </div>
                                            @error('precio_venta')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="stock_minimo">Stock Mínimo<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-arrow-down"></i></span>
                                                </div>
                                                <input type="number" class="form-control" value="{{ old('stock_minimo') }}" name="stock_minimo" id="stock_minimo" required>
                                            </div>
                                            @error('stock_minimo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="stock_maximo">Stock Máximo<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-arrow-up"></i></span>
                                                </div>
                                                <input type="number" class="form-control" value="{{ old('stock_maximo') }}" name="stock_maximo" id="stock_maximo" required >
                                            </div>
                                            @error('stock_maximo')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="unidad_medida">Unidad Media<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-balance-scale"></i></span>
                                                </div>
                                                <select name="unidad_medida" id="unidad_medida" class="form-control" required>                                                   
                                                        <!-- Farmacia -->
                                                        <optgroup label="Farmacia">
                                                            <option value="mg">mg (miligramos)</option>
                                                            <option value="g">g (gramos)</option>
                                                            <option value="kg">kg (kilogramos)</option>
                                                            <option value="ml">ml (mililitros)</option>
                                                            <option value="l">l (litros)</option>
                                                            <option value="tableta">tableta</option>
                                                            <option value="capsula">cápsula</option>
                                                            <option value="ampolla">ampolla</option>
                                                            <option value="frasco">frasco</option>
                                                            <option value="gotas">gotas</option>
                                                        </optgroup>

                                                        <!-- Ferretería -->
                                                        <optgroup label="Ferretería">
                                                            <option value="pieza">pieza</option>
                                                            <option value="metro">metro</option>
                                                            <option value="cm">cm (centímetro)</option>
                                                            <option value="mm">mm (milímetro)</option>
                                                            <option value="m2">m² (metro cuadrado)</option>
                                                            <option value="m3">m³ (metro cúbico)</option>
                                                            <option value="lt">lt (litro)</option>
                                                            <option value="rollo">rollo</option>
                                                            <option value="paquete">paquete</option>
                                                            <option value="caja">caja</option>
                                                            <option value="bulto">bulto</option>
                                                        </optgroup>

                                                        <!-- Fontanería -->
                                                        <optgroup label="Fontanería">
                                                            <option value="pieza">pieza</option>
                                                            <option value="conector">conector</option>
                                                            <option value="codo">codo</option>
                                                            <option value="tee">tee</option>
                                                            <option value="valvula">válvula</option>
                                                            <option value="niple">niple</option>
                                                            <option value="tuerca">tuerca</option>
                                                            <option value="abrazadera">abrazadera</option>
                                                            <option value="tramo">tramo</option>
                                                            <option value="metro_lineal">metro lineal</option>
                                                            <option value="rollo">rollo</option>
                                                            <option value="juego">juego</option>
                                                        </optgroup>

                                                        <!-- Tiendita / Minisúper -->
                                                        <optgroup label="Tienda / Minisúper">
                                                            <option value="unidad">unidad</option>
                                                            <option value="docena">docena</option>
                                                            <option value="bolsa">bolsa</option>
                                                            <option value="botella">botella</option>
                                                            <option value="lata">lata</option>
                                                            <option value="carton">cartón</option>
                                                            <option value="sobre">sobre</option>
                                                            <option value="pack">pack</option>
                                                        </optgroup>

                                                        <!-- Frutas y Verduras -->
                                                        <optgroup label="Frutas y Verduras">
                                                            <option value="manojo">manojo</option>
                                                            <option value="racimo">racimo</option>
                                                            <option value="kg">kg (kilogramo)</option>
                                                            <option value="gr">gr (gramo)</option>
                                                            <option value="arroba">arroba</option>
                                                            <option value="cesta">cesta</option>
                                                        </optgroup>

                                                        <!-- Genéricas -->
                                                        <optgroup label="Genéricas">
                                                            <option value="u">u (unidad)</option>
                                                            <option value="n/a">N/A</option>
                                                        </optgroup>

                                                </select>
                                            </div>
                                            @error('unidad_medida')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="activa">Estado<sup class="text-danger">(*)</sup></label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-toggle-on"></i></span>
                                                </div>
                                                <select name="estado" id="estado" class="form-control" required >
                                                    <option value="">Seleccione un estado</option>
                                                    <option value="1" {{ old('estado') == 1 ? 'selected' : '' }}>Activo</option>
                                                    <option value="0" {{ old('estado') == 0 ? 'selected' : '' }}>Inactivo</option>
                                                </select>
                                            </div>
                                            @error('activa')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div> 
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="imagen">Imagen del producto <sup class="text-danger">(*)</sup></label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-image"></i></span>
                                    </div>
                                    <input type="file" class="form-control" name="imagen" id="imagen" accept="image/* " onchange="previewImage(event)" required>
                                </div>
                                @error('imagen')
                                    <small style="color: red">{{ $message }}</small>
                                @enderror
                            </div>
                            <br><br><br>
                            <img id="ImgPreview" src="#" alt="Imagen previa" style=" max-width: 100%; max-height: 200px;">
                            <script>
                                        function previewImage(event) {
                                            const input = event.target;
                                            const file = input.files[0]; // CORREGIDO

                                            if (file) {
                                                const reader = new FileReader();
                                                reader.onload = function(e) { // CORREGIDO
                                                    const imgPreview = document.getElementById('ImgPreview');
                                                    imgPreview.src = e.target.result;
                                                    imgPreview.style.display = 'block';
                                                };
                                                reader.readAsDataURL(file); // CORREGIDO
                                            }
                                        }
                                    </script>
                        </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <a href="{{ url('/admin/productos') }}" class="btn btn-warning btn-block"> <i class="fas fa-times-circle"></i> Cancelar</a>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i> Guardar</button>
                            </div>
                        </div>
                    </div>
                </form>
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
   .ck.ck-editor {
       width: 100% !important;
   }
   
   .ck-editor__editable {
       width: 100% !important;
       min-height: 300px;
       box-sizing: border-box;
   }
   
   .ck.ck-toolbar {
       flex-wrap: wrap;
   }
   
   @media (max-width: 768px) {
       .ck-editor__editable {
           min-height: 250px;
           padding: 10px;
       }
   }
</style>
  
@stop

@section('js')
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
   ClassicEditor
       .create(document.querySelector('#descripcion'), {
           toolbar: {
               items: [
                   'heading', '|',
                   'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                   'link', 'bulletedList', 'numberedList', '|',
                   'outdent', 'indent', '|',
                   'alignment', '|',
                   'blockQuote', 'insertTable', 'mediaEmbed', '|',
                   'undo', 'redo', '|',
                   'fontBackgroundColor', 'fontColor', 'fontSize', 'fontFamily', '|',
                   'code', 'codeBlock', 'htmlEmbed', '|',
                   'sourceEditing'
               ],
               shouldNotGroupWhenFull: true
           },
           language: 'es'
       })
       .then(editor => {
           // Forzar responsive después de crear el editor
           const editorEl = editor.ui.view.element;
           editorEl.style.width = '100%';
           editorEl.querySelector('.ck-editor__editable').style.width = '100%';
       }) 
       .catch(error => {
           console.error(error);
       });
</script>

@stop