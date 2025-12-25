<h1 class="nombrepagina">Loging</h1>
<p class="descripcion-pagina">Inicia sesion con tus datos ya</p>

    <?php
    include_once __DIR__ . '/../templates/alertas.php';
    ?>

    <form class="formulario" method="post" action="/">
    <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Tu Email" value="<?php echo s($auth->email); ?>">
              
    </div>
 
    <div class="campo">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Tu Password">
    </div>

    <input type="submit" class="boton" value="Iniciar Sesion">

    
</form> 
    
    <div class="acciones">
        <a href="/crear-cuenta">¿Aun no tienes cuenta? Crea una</a>
        <a href="/olvide">¿Olvidaste tu password?</a>
        
    </div>