@extends('backend.menus.superior')

@section('content-admin-css')
    <link href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}" type="text/css" rel="stylesheet" />
    <link href="{{ asset('css/dataTables.bootstrap4.css') }}" type="text/css" rel="stylesheet" />
    <link href="{{ asset('css/toastr.min.css') }}" type="text/css" rel="stylesheet" />
    <link href="{{ asset('css/estiloToggle.css') }}" type="text/css" rel="stylesheet" />

@stop

<style>
    table{
        /*Ajustar tablas*/
        table-layout:fixed;
    }
    #card-header-color {
        background-color: #673AB7 !important;
    }

    /* ---- Modal producto ---- */
    #modalProducto .modal-header {
        background-color: #673AB7;
        color: #fff;
    }
    #modalProducto .modal-header .close {
        color: #fff;
        opacity: .85;
        text-shadow: none;
    }
    #modalProducto label {
        font-weight: 600;
        margin-bottom: 4px;
    }
    #modalProducto .seccion-titulo {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #673AB7;
        border-bottom: 1px solid #e9e4f5;
        padding-bottom: 6px;
        margin: 4px 0 14px;
    }
    .preview-imagen {
        position: relative;
        width: 100%;
        aspect-ratio: 3 / 2;          /* 600 x 400 */
        border: 2px dashed #cfc6e6;
        border-radius: 8px;
        background: #f7f5fc;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: border-color .2s;
    }
    .preview-imagen:hover { border-color: #673AB7; }
    .preview-imagen img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
    }
    .preview-imagen.con-imagen img { display: block; }
    .preview-imagen.con-imagen .preview-vacio { display: none; }
    .preview-vacio {
        text-align: center;
        color: #8c84a8;
        font-size: 13px;
    }
    .preview-vacio i {
        font-size: 34px;
        display: block;
        margin-bottom: 6px;
    }
    .opciones-producto .custom-control {
        padding-top: 4px;
        padding-bottom: 4px;
    }
    .opciones-producto .custom-control-label {
        font-weight: 500 !important;
        cursor: pointer;
    }
    .custom-switch .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #2ab934;
        border-color: #2ab934;
    }
    .ubicacion-ayuda {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
    }

    /* ---- Tabla: arrastrar para reordenar ---- */
    #tablecontents tr { cursor: move; }
    #tablecontents .ui-sortable-helper {
        display: table;
        background: #fff;
        box-shadow: 0 4px 14px rgba(0,0,0,.15);
    }
    .handle-orden { color: #b5aecb; margin-right: 6px; }
</style>

<section class="content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <h1>Lista de Productos</h1>

            <button type="button" style="margin-left: 30px" onclick="modalNuevo()" class="btn btn-info btn-sm">
                <i class="fas fa-plus"></i>
                Nuevo Producto
            </button>
        </div>

    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header" id="card-header-color">
                <h3 class="card-title" style="color: white">Categoría: {{ $categoria }}</h3>
                <div class="card-tools" style="color: rgba(255,255,255,.85); font-size: 13px; padding-top: 4px">
                    <i class="fas fa-arrows-alt-v"></i>&nbsp; Arrastra las filas para cambiar el orden
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div id="tablaDatatable">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- modal producto (nuevo / editar) -->
<div class="modal fade" id="modalProducto" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="titulo-modal">Nuevo Producto</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formulario-producto" onsubmit="return false;">
                    <input type="hidden" id="id-producto">

                    <div class="row">

                        <!-- Columna izquierda: imagen -->
                        <div class="col-lg-5">
                            <div class="seccion-titulo">Imagen</div>

                            <div class="preview-imagen" id="preview-imagen" onclick="document.getElementById('imagen-producto').click()">
                                <img id="preview-img" alt="Vista previa">
                                <div class="preview-vacio">
                                    <i class="far fa-image"></i>
                                    Haz clic para seleccionar una imagen<br>
                                    <small>Recomendado: 600 x 400 px (.jpg, .png)</small>
                                </div>
                            </div>

                            <input type="file" id="imagen-producto" class="d-none" accept="image/jpeg, image/jpg, image/png" onchange="imagenSeleccionada(this)"/>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('imagen-producto').click()">
                                    <i class="fas fa-upload"></i>&nbsp; <span id="texto-boton-imagen">Seleccionar imagen</span>
                                </button>
                                <small class="text-muted text-truncate ml-2" id="nombre-archivo" style="max-width: 55%"></small>
                            </div>

                            <div class="opciones-producto mt-3">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="toggle-imagen">
                                    <label class="custom-control-label" for="toggle-imagen">Mostrar imagen en la app</label>
                                </div>
                            </div>
                        </div>

                        <!-- Columna derecha: datos -->
                        <div class="col-lg-7 mt-4 mt-lg-0">
                            <div class="seccion-titulo">Información</div>

                            <div class="form-group">
                                <label for="nombre-producto">Nombre <span class="text-danger">*</span></label>
                                <input type="text" maxlength="150" autocomplete="off" class="form-control" id="nombre-producto" placeholder="Ej: Pupusa de Queso">
                            </div>

                            <div class="form-group">
                                <label for="descripcion-producto">Descripción</label>
                                <textarea maxlength="2000" rows="3" class="form-control" id="descripcion-producto" placeholder="Descripción del producto (opcional)"></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-sm-6">
                                    <label for="precio-producto">Precio <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                        <input type="number" step="0.01" min="0" autocomplete="off" class="form-control" id="precio-producto" placeholder="0.00">
                                    </div>
                                </div>

                                <div class="form-group col-sm-6 opciones-producto">
                                    <label>Opciones</label>
                                    <div class="custom-control custom-switch" id="grupo-activo">
                                        <input type="checkbox" class="custom-control-input" id="toggle-activo">
                                        <label class="custom-control-label" for="toggle-activo">Producto activo</label>
                                    </div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="toggle-nota" onchange="mostrarNota()">
                                        <label class="custom-control-label" for="toggle-nota">Pedir nota al cliente</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" id="grupo-nota" style="display: none">
                                <label for="nota-producto">Nota <span class="text-danger">*</span></label>
                                <input type="text" autocomplete="off" maxlength="500" class="form-control" id="nota-producto" placeholder="Ej: ¿Con o sin curtido?">
                            </div>

                            <!-- Ubicación (solo editar) -->
                            <div id="seccion-ubicacion" style="display: none">
                                <div class="seccion-titulo mt-2">Ubicación</div>
                                <div class="form-row">
                                    <div class="form-group col-sm-8">
                                        <label for="categoria-producto">Categoría</label>
                                        <select class="form-control" id="categoria-producto" onchange="llenarPosiciones()"></select>
                                    </div>
                                    <div class="form-group col-sm-4">
                                        <label for="posicion-producto">Posición</label>
                                        <select class="form-control" id="posicion-producto"></select>
                                    </div>
                                </div>
                                <div class="ubicacion-ayuda" id="ayuda-ubicacion"></div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="guardar()">
                    <i class="fas fa-save"></i>&nbsp; Guardar
                </button>
            </div>
        </div>
    </div>
</div>

@extends('backend.menus.footerjs')
@section('archivos-js')

    <script src="{{ asset('js/jquery-ui-drag.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/datatables-drag.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('js/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/axios.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('js/alertaPersonalizada.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function(){
            recargar();
        });
    </script>

    <script>

        var ID_CATEGORIA = {{ $id }};
        var URL_IMAGENES = "{{ url('storage/imagenes') }}/";

        // Datos del producto en edición
        var categoriaOriginal = null;
        var posicionOriginal = null;
        var listaCategorias = [];

        // Al volver con "Atrás" desde Modificadores el navegador puede mostrar la página desde caché;
        // recargamos la tabla para que el contador de modificadores esté actualizado.
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) { recargar(); }
        });

        function recargar(){
            var ruta = "{{ URL::to('/admin/productos/tablas') }}/" + ID_CATEGORIA;
            $('#tablaDatatable').load(ruta);
        }

        // ---------- Utilidades del formulario ----------

        function limpiarFormulario(){
            document.getElementById('formulario-producto').reset();
            $('#id-producto').val('');
            ponerPreview(null);
            $('#nombre-archivo').text('');
            $('#texto-boton-imagen').text('Seleccionar imagen');
            mostrarNota();
        }

        function ponerPreview(src){
            if(src){
                $('#preview-img').attr('src', src);
                $('#preview-imagen').addClass('con-imagen');
                $('#texto-boton-imagen').text('Cambiar imagen');
            }else{
                $('#preview-img').attr('src', '');
                $('#preview-imagen').removeClass('con-imagen');
            }
        }

        function imagenSeleccionada(input){
            if(!(input.files && input.files[0])) { return; }

            var file = input.files[0];
            if(!file.type.match(/^image\/(jpeg|png)$/)){
                toastr.error('Formato de imagen permitido: .png .jpg .jpeg');
                input.value = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e){ ponerPreview(e.target.result); };
            reader.readAsDataURL(file);

            $('#nombre-archivo').text(file.name).attr('title', file.name);
            // si sube una imagen, lo normal es querer mostrarla
            $('#toggle-imagen').prop('checked', true);
        }

        function mostrarNota(){
            if($('#toggle-nota').is(':checked')){
                $('#grupo-nota').slideDown(150);
            }else{
                $('#grupo-nota').slideUp(150);
            }
        }

        function buscarCategoria(id){
            for(var i = 0; i < listaCategorias.length; i++){
                var cats = listaCategorias[i].categorias;
                for(var j = 0; j < cats.length; j++){
                    if(cats[j].id == id){ return cats[j]; }
                }
            }
            return null;
        }

        function llenarCategorias(){
            var select = $('#categoria-producto').empty();

            listaCategorias.forEach(function(grupo){
                if(grupo.categorias.length === 0){ return; }
                var optgroup = $('<optgroup>').attr('label', grupo.bloque);
                grupo.categorias.forEach(function(c){
                    optgroup.append($('<option>').val(c.id).text(c.nombre));
                });
                select.append(optgroup);
            });

            select.val(categoriaOriginal);
        }

        // Llena las posiciones posibles según la categoría elegida
        function llenarPosiciones(){
            var idCat = $('#categoria-producto').val();
            var cat = buscarCategoria(idCat);
            var mismaCategoria = (idCat == categoriaOriginal);

            // En otra categoría hay un lugar más (el producto se agrega)
            var total = cat ? cat.total : 0;
            if(!mismaCategoria){ total += 1; }
            if(total < 1){ total = 1; }

            var select = $('#posicion-producto').empty();
            for(var i = 1; i <= total; i++){
                var texto = i;
                if(i === 1){ texto += ' (primero)'; }
                else if(i === total){ texto += ' (último)'; }
                select.append($('<option>').val(i).text(texto));
            }

            select.val(mismaCategoria ? posicionOriginal : total);

            if(mismaCategoria){
                $('#ayuda-ubicacion').html('<i class="fas fa-info-circle"></i> Cambia la posición para mover el producto dentro de esta categoría.');
            }else{
                $('#ayuda-ubicacion').html('<i class="fas fa-exchange-alt"></i> El producto se moverá a <b></b> y dejará de aparecer en esta lista.');
                $('#ayuda-ubicacion b').text(cat ? cat.nombre : '');
            }
        }

        // Valida y devuelve los datos comunes, o null si hay error
        function leerFormulario(){
            var nombre = $('#nombre-producto').val().trim();
            var descripcion = $('#descripcion-producto').val();
            var precioTexto = $('#precio-producto').val().trim();
            var nota = $('#nota-producto').val().trim();
            var imagen = document.getElementById('imagen-producto');
            var check_nota = $('#toggle-nota').is(':checked') ? 1 : 0;
            var check_imagen = $('#toggle-imagen').is(':checked') ? 1 : 0;

            if(nombre === ''){
                toastr.error('Nombre es requerido');
                $('#nombre-producto').focus();
                return null;
            }

            if(nombre.length > 150){
                toastr.error('Nombre máximo 150 caracteres');
                return null;
            }

            if(descripcion.length > 2000){
                toastr.error('Descripción máximo 2000 caracteres');
                return null;
            }

            if(precioTexto === ''){
                toastr.error('Precio es requerido');
                $('#precio-producto').focus();
                return null;
            }

            if(!/^\d+(\.\d+)?$/.test(precioTexto)){
                toastr.error('Precio debe ser un número válido');
                $('#precio-producto').focus();
                return null;
            }

            var precio = parseFloat(precioTexto);

            if(precio <= 0){
                toastr.error('Precio debe ser mayor a 0');
                return null;
            }

            if(precio > 1000000){
                toastr.error('Máximo 1 millón');
                return null;
            }

            if(check_nota === 1 && nota === ''){
                toastr.error('Escribe la nota o desactiva "Pedir nota al cliente"');
                $('#nota-producto').focus();
                return null;
            }

            if(nota.length > 500){
                toastr.error('Nota máximo 500 caracteres');
                return null;
            }

            var formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('descripcion', descripcion);
            formData.append('precio', precio.toFixed(2));
            formData.append('cbnota', check_nota);
            formData.append('cbimagen', check_imagen);
            formData.append('nota', nota);

            var tieneArchivo = imagen.files && imagen.files[0];
            if(tieneArchivo){
                formData.append('imagen', imagen.files[0]);
            }

            return { formData: formData, tieneArchivo: tieneArchivo, check_imagen: check_imagen };
        }

        // ---------- Nuevo ----------

        function modalNuevo(){
            limpiarFormulario();
            $('#titulo-modal').text('Nuevo Producto');
            $('#grupo-activo').hide();
            $('#seccion-ubicacion').hide();
            $('#modalProducto').modal('show');
        }

        // ---------- Editar ----------

        function informacion(id){

            openLoading();

            axios.post('/admin/productos/informacion',{
                'id': id
            })
                .then((response) => {
                    closeLoading();
                    if(response.data.success === 1){

                        var p = response.data.producto;

                        limpiarFormulario();
                        $('#titulo-modal').text('Editar Producto');
                        $('#grupo-activo').show();
                        $('#seccion-ubicacion').show();

                        $('#id-producto').val(id);
                        $('#nombre-producto').val(p.nombre);
                        $('#descripcion-producto').val(p.descripcion);
                        $('#precio-producto').val(parseFloat(p.precio).toFixed(2));
                        $('#nota-producto').val(p.nota);

                        $('#toggle-activo').prop('checked', p.activo == 1);
                        $('#toggle-nota').prop('checked', p.utiliza_nota == 1);
                        $('#toggle-imagen').prop('checked', p.utiliza_imagen == 1);
                        $('#grupo-nota').toggle(p.utiliza_nota == 1);

                        if(p.imagen){
                            ponerPreview(URL_IMAGENES + p.imagen);
                        }

                        categoriaOriginal = p.id_categorias;
                        posicionOriginal = response.data.posicion;
                        listaCategorias = response.data.cate;
                        llenarCategorias();
                        llenarPosiciones();

                        $('#modalProducto').modal('show');

                    }else{
                        toastr.error('Error al buscar');
                    }
                })
                .catch((error) => {
                    toastr.error('Error al buscar');
                    closeLoading();
                });
        }

        // ---------- Guardar ----------

        function guardar(){
            var id = $('#id-producto').val();
            var datos = leerFormulario();
            if(!datos){ return; }

            var esEditar = id !== '';

            if(!esEditar && datos.check_imagen === 1 && !datos.tieneArchivo){
                toastr.error('Para mostrar imagen, selecciona una imagen');
                return;
            }

            if(esEditar && datos.check_imagen === 1 && !datos.tieneArchivo && !$('#preview-imagen').hasClass('con-imagen')){
                toastr.error('Para mostrar imagen, selecciona una imagen');
                return;
            }

            var formData = datos.formData;
            var url;

            if(esEditar){
                url = '/admin/productos/editar';
                formData.append('id', id);
                formData.append('cbactivo', $('#toggle-activo').is(':checked') ? 1 : 0);

                var idCat = $('#categoria-producto').val();
                var pos = $('#posicion-producto').val();
                if(idCat){ formData.append('idcategoria', idCat); }
                if(pos && (idCat != categoriaOriginal || pos != posicionOriginal)){
                    formData.append('posicion', pos);
                }
            }else{
                url = '/admin/productos/nuevo';
                formData.append('idcategoria', ID_CATEGORIA);
            }

            openLoading();

            axios.post(url, formData)
                .then((response) => {
                    closeLoading();
                    if (response.data.success === 1) {
                        $('#modalProducto').modal('hide');
                        if(esEditar && response.data.movido === 1){
                            toastr.success('Producto movido a ' + $('#categoria-producto option:selected').text());
                        }else{
                            toastr.success(esEditar ? 'Actualizado correctamente' : 'Registrado correctamente');
                        }
                        recargar();
                    }
                    else if (response.data.success === 3) {
                        toastr.error('No se puede utilizar imagen si no hay una guardada');
                    }
                    else {
                        toastr.error('Error al guardar');
                    }
                })
                .catch((error) => {
                    closeLoading();
                    if(error.response && error.response.status === 422){
                        toastr.error('Revisa los datos ingresados');
                    }else{
                        toastr.error('Error al guardar');
                    }
                });
        }

        function verCategorias(id) {
            window.location.href="{{ url('/admin/categorias/') }}/"+id;
        }

    </script>


@endsection
