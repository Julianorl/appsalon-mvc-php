<h1 class="nombrepagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el siguiente formulario para crear una cuenta</p>

    <?php
    include_once __DIR__ . '/../templates/alertas.php';
    ?>
<form class="formulario" method="post" action="/crear-cuenta" >
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input 
            type="text"
            id="nombre"
            name="nombre"
            placeholder="Tu Nombre"
            value="<?php echo s($usuario->nombre);?>"/>
    </div>
    <div class="campo">
        <label for="apellido">Apellido</label>
        <input 
            type="text"
            id="apellido"
            name="apellido"
            placeholder="Tu apellido"
             value="<?php echo s($usuario->apellido);?>"
            />
    </div>
 
    <div class="campo">
        <label for="telefono">telefono</label>
        <input 
            type="tel"
            id="telefono"
            name="telefono"
            placeholder="Tu telefono"
            value="<?php echo s($usuario->telefono); ?>"
            />
    </div>

    <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            name="email"
            placeholder="Tu e-mail"
            value="<?php echo s($usuario->email); ?>"
            />
    </div>
    <div class="campo">
        <label for="password">password</label>
        <input 
            type="password"
            id="password"
            name="password"
            placeholder="Registre un password"
            value="<?php echo s($usuario->password); ?>"
            />
    </div>
    
    <input type="submit" class="boton" value="Crear Cuenta" >
    
</form>


     
<div class="acciones">
        <a href="/">¿Ya tienes cuenta? Inicia seción</a> 
        <a href="/olvide">¿Olvidaste tu password?</a>
        
    </div>
