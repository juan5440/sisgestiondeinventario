@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <nav aria-label="breadcrumb" style="font-size: 18pt">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/admin/productos') }}">Productos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edición de Producto</li>
        </ol>
    </nav>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12" style="margin: auto">
            <div class="card  card-success">
              <div class="card-header">
                <h3 class="card-title"><b>Llene los campos del formulario</b></h3>

                
                <!-- /.card-tools -->
              </div>
              <!-- /.card-header -->
              <div class="card-body" style="display: block;">
                <form action=" {{ url('/admin/productos/'.$producto->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT')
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
                                            <select class="form-control" name="categoria_id" id="categoria_id" >
                                                <option value="">Seleccione una categoría</option>
                                                @foreach ($categorias as $categoria)
                                                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                                        {{ $categoria->nombre }}
                                                    </option>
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
                                        <input type="text" class="form-control" value="{{ old('codigo', $producto->codigo) }}" name="codigo" id="codigo" required placeholder="Ingrese el codigo del producto">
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
                                                <input type="text" class="form-control" value="{{ old('nombre', $producto->nombre) }}" name="nombre" id="nombre" required placeholder="Ingrese el nombre del producto">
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
                                                <textarea id="descripcion" name="descripcion">{{ old('descripcion', $producto->descripcion) }}</textarea>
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
                                                <input type="text" class="form-control" value="{{ old('precio_compra', $producto->precio_compra) }}" name="precio_compra" id="precio_compra" required >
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
                                                <input type="text" class="form-control" value="{{ old('precio_venta', $producto->precio_venta) }}" name="precio_venta" id="precio_venta" required >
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
                                                <input type="number" class="form-control" value="{{ old('stock_minimo', $producto->stock_minimo) }}" name="stock_minimo" id="stock_minimo" required>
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
                                                <input type="number" class="form-control" value="{{ old('stock_maximo', $producto->stock_maximo) }}" name="stock_maximo" id="stock_maximo" required >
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
                                                    <option value="mg" {{ old('unidad_medida', $producto->unidad_medida) == 'mg' ? 'selected' : '' }}>mg (miligramos)</option>
                                                    <option value="g" {{ old('unidad_medida', $producto->unidad_medida) == 'g' ? 'selected' : '' }}>g (gramos)</option>
                                                    <option value="kg" {{ old('unidad_medida', $producto->unidad_medida) == 'kg' ? 'selected' : '' }}>  kg (kilogramos)</option>
                                                    <option value="ml" {{ old('unidad_medida', $producto->unidad_medida) == 'ml' ? 'selected' : '' }}>ml (mililitros)</option>
                                                    <option value="l" {{ old('unidad_medida', $producto->unidad_medida) == 'l' ? 'selected' : '' }}>l (litros)</option>
                                                    <option value="tableta" {{ old('unidad_medida', $producto->unidad_medida) == 'tableta' ? 'selected' : '' }}>tableta</option>
                                                    <option value="capsula" {{ old('unidad_medida', $producto->unidad_medida) == 'capsula' ? 'selected' : '' }}>cápsula</option>
                                                    <option value="ampolla" {{ old('unidad_medida', $producto->unidad_medida) == 'ampolla' ? 'selected' : '' }}>ampolla</option>
                                                    <option value="frasco" {{ old('unidad_medida', $producto->unidad_medida) == 'frasco' ? 'selected' : '' }}>frasco</option>
                                                    <option value="gotas" {{ old('unidad_medida', $producto->unidad_medida) == 'gotas' ? 'selected' : '' }}>gotas</option>
                                                </optgroup>

                                                        <!-- Ferretería -->
                                                        <optgroup label="Ferretería">
                                                            <option value="pieza" {{ old('unidad_medida', $producto->unidad_medida) == 'pieza' ? 'selected' : '' }}>pieza</option>
                                                            <option value="metro" {{ old('unidad_medida', $producto->unidad_medida) == 'metro' ? 'selected' : '' }}>metro</option>
                                                            <option value="cm" {{ old('unidad_medida', $producto->unidad_medida) == 'cm' ? 'selected' : '' }}>cm (centímetro)</option>
                                                            <option value="mm" {{ old('unidad_medida', $producto->unidad_medida) == 'mm' ? 'selected' : '' }}>mm (milímetro)</option>
                                                            <option value="m2" {{ old('unidad_medida', $producto->unidad_medida) == 'm2' ? 'selected' : '' }}>m² (metro cuadrado)</option>
                                                            <option value="m3" {{ old('unidad_medida', $producto->unidad_medida) == 'm3' ? 'selected' : '' }}>m³ (metro cúbico)</option>
                                                            <option value="lt" {{ old('unidad_medida', $producto->unidad_medida) == 'lt' ? 'selected' : '' }}>lt (litro)</option>
                                                            <option value="rollo" {{ old('unidad_medida', $producto->unidad_medida) == 'rollo' ? 'selected' : '' }}>rollo</option>
                                                            <option value="paquete" {{ old('unidad_medida', $producto->unidad_medida) == 'paquete' ? 'selected' : '' }}>paquete</option>
                                                            <option value="caja" {{ old('unidad_medida', $producto->unidad_medida) == 'caja' ? 'selected' : '' }}>caja</option>
                                                            <option value="bulto" {{ old('unidad_medida', $producto->unidad_medida) == 'bulto' ? 'selected' : '' }}>bulto</option>
                                                        </optgroup>

                                                        <!-- Fontanería -->
                                                        <optgroup label="Fontanería">
                                                            <option value="pieza" {{ old('unidad_medida', $producto->unidad_medida) == 'pieza' ? 'selected' : '' }}>pieza</option>
                                                            <option value="conector" {{ old('unidad_medida', $producto->unidad_medida) == 'conector' ? 'selected' : '' }}>conector</option>
                                                            <option value="codo" {{ old('unidad_medida', $producto->unidad_medida) == 'codo' ? 'selected' : '' }}>codo</option>
                                                            <option value="tee" {{ old('unidad_medida', $producto->unidad_medida) == 'tee' ? 'selected' : '' }}>tee</option>
                                                            <option value="valvula" {{ old('unidad_medida', $producto->unidad_medida) == 'valvula' ? 'selected' : '' }}>válvula</option>
                                                            <option value="niple" {{ old('unidad_medida', $producto->unidad_medida) == 'niple' ? 'selected' : '' }}>niple</option>
                                                            <option value="tuerca" {{ old('unidad_medida', $producto->unidad_medida) == 'tuerca' ? 'selected' : '' }}>tuerca</option>
                                                            <option value="abrazadera" {{ old('unidad_medida', $producto->unidad_medida) == 'abrazadera' ? 'selected' : '' }}>abrazadera</option>
                                                            <option value="tramo" {{ old('unidad_medida', $producto->unidad_medida) == 'tramo' ? 'selected' : '' }}>tramo</option>
                                                            <option value="metro_lineal" {{ old('unidad_medida', $producto->unidad_medida) == 'metro_lineal' ? 'selected' : '' }}>metro lineal</option>
                                                            <option value="rollo" {{ old('unidad_medida', $producto->unidad_medida) == 'rollo' ? 'selected' : '' }}>rollo</option>
                                                            <option value="juego" {{ old('unidad_medida', $producto->unidad_medida) == 'juego' ? 'selected' : '' }}>juego</option>
                                                        </optgroup>

                                                        <!-- Tiendita / Minisúper -->
                                                        <optgroup label="Tienda / Minisúper">
                                                            <option value="unidad" {{ old('unidad_medida', $producto->unidad_medida) == 'unidad' ? 'selected' : '' }}>unidad</option>
                                                            <option value="docena" {{ old('unidad_medida', $producto->unidad_medida) == 'docena' ? 'selected' : '' }}>docena</option>
                                                            <option value="bolsa" {{ old('unidad_medida', $producto->unidad_medida) == 'bolsa' ? 'selected' : '' }}>bolsa</option>
                                                            <option value="botella" {{ old('unidad_medida', $producto->unidad_medida) == 'botella' ? 'selected' : '' }}>botella</option>
                                                            <option value="lata" {{ old('unidad_medida', $producto->unidad_medida) == 'lata' ? 'selected' : '' }}>lata</option>
                                                            <option value="carton" {{ old('unidad_medida', $producto->unidad_medida) == 'carton' ? 'selected' : '' }}>cartón</option>
                                                            <option value="sobre" {{ old('unidad_medida', $producto->unidad_medida) == 'sobre' ? 'selected' : '' }}>sobre</option>
                                                            <option value="pack" {{ old('unidad_medida', $producto->unidad_medida) == 'pack' ? 'selected' : '' }}>pack</option>
                                                        </optgroup>

                                                        <!-- Frutas y Verduras -->
                                                        <optgroup label="Frutas y Verduras">
                                                            <option value="manojo" {{ old('unidad_medida', $producto->unidad_medida) == 'manojo' ? 'selected' : '' }}>manojo</option>
                                                            <option value="racimo"  {{ old('unidad_medida', $producto->unidad_medida) == 'racimo' ? 'selected' : '' }}>racimo</option>
                                                            <option value="kg" {{ old('unidad_medida', $producto->unidad_medida) == 'kg' ? 'selected' : '' }}>kg (kilogramo)</option>
                                                            <option value="gr" {{ old('unidad_medida', $producto->unidad_medida) == 'gr' ? 'selected' : '' }}>gr (gramo)</option>
                                                            <option value="arroba" {{ old('unidad_medida', $producto->unidad_medida) == 'arroba' ? 'selected' : '' }}>arroba</option>
                                                            <option value="cesta" {{ old('unidad_medida', $producto->unidad_medida) == 'cesta' ? 'selected' : '' }}>cesta</option>
                                                        </optgroup>

                                                        <!-- Genéricas -->
                                                        <optgroup label="Genéricas">
                                                            <option value="u" {{ old('unidad_medida', $producto->unidad_medida) == 'u' ? 'selected' : '' }}>u (unidad)</option>
                                                            <option value="n/a" {{ old('unidad_medida', $producto->unidad_medida) == 'n/a' ? 'selected' : '' }}>N/A</option>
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
                                                    <option value="1" {{ old('estado', $producto->estado) == 1 ? 'selected' : '' }}>Activo</option>
                                                    <option value="0" {{ old('estado', $producto->estado) == 0 ? 'selected' : '' }}>Inactivo</option>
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
                                    <input type="file" class="form-control" value="" name="imagen" id="imagen" accept="image/* " onchange="previewImage(event)" >
                                </div>
                                @error('imagen')
                                    <small style="color: red">{{ $message }}</small>
                                @enderror
                            </div>
                            <br><br><br>
                            <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->imagen }}" class="img-thumbnail" width="100%" height="auto">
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
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-sync"></i> Actualizar</button>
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