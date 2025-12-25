<h1 class="nombre-pagina">"desde recuperar password"</h1>
<p class="descripcion-pagina">Coloca nuevo password  a continuacion</p>

<?php
include_once __DIR__ . '/../templates/alertas.php'; 
if($error) return null;
?>


<form class="formulario" method="POST" action="">
    <div class="campo">
            <label for="password">Password</label>
            <input 
            type="password"
             id= "password"
             name="password"
             placeholder="Tu nuevo password"
             />
    </div>
    <input type="submit" class="boton" value="Guardar nuevo password">
    <div class="acciones">
    
    <a href="/">¿Ya tienes cuenta? Inicia seción</a>    
    <a href="/crear-cuenta">¿Aun no tienes cuenta? Crea una</a>
           
    </div>
</form>