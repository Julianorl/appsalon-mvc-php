<h1 class="">Crear nueva cita</h1>
<p class="descripcion-pagina">Elige el(los) servicio(s)</p>

<?php include_once __DIR__ . '/../templates/barra.php'; ?>

<div id="app">
    <nav class="tabs">
        <button class="actual" type="button" data-paso= "1">Servicios</button>
        <button  type="button" data-paso = "2">Informacion Cita</button>
        <button type="button" data-paso = "3">Resumen</button>
    </nav>

    <div id="paso-1" class="seccion">
        <h3>Servicios</h3>
        <p class="texcenter">Elige servicios a continuacion</p>
        <div id="servicios" class="listado-servicios"></div>
    </div>
    <div id="paso-2" class="seccion">
        <h3>Informacion personal</h3>
        <p class="texcenter">Ingresa informacion personal</p>

        <form class="formulario">
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input 
                    id="nombre"
                    type="text"
                    placeholder="Tu nombre"
                    value="<?php echo $nombre; ?>"
                    disabled>
            </div>
            <div class="campo">
                <label for="fecha">Fecha</label>
                <input 
                    type="date"
                    id="fecha" 
                    min="<?php echo date('Y-m-d', strtotime('+1 day')) ; ?>">
            </div>
            <div class="campo">
                <label for="hora">Hora</label>
                <input 
                    type="time"
                    id="hora">
            </div>
        </form>

    </div>
    <div id="paso-3" class="seccion contenido-resumen">
        <h3>Resumen de servicios</h3>
        <p class="texcenter">Verifica que todo sea correcto</p>

    </div>

    <div class="paginacion">
        <button
            id="anterior"
            class="boton"
            >&laquo; Anterior
        </button>
        <button
            id="siguiente"
            class="boton"
            > Siguiente</h3> &raquo;
        </button>
    </div>
    <input type="hidden" id="id" value="<?php echo $id; ?>">

</div>

<?php   
    $script = "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script src='build/js/app.js'></script>
    ";

?>
    
 