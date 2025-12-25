<h1>Recuperar password</h1>
<p class="descripcion-pagina">Indica un correo para reestablecer el password</p>

    <?php
    include_once __DIR__ . '/../templates/alertas.php';
    ?>


    <form class="formulario" action="/olvide" method="post">
        <div class="campo">
        <label for="email">Email</label>
        <input 
            type="email"
            id="email"
            name="email"
            placeholder="Tu e-mail"
            />
         </div>

    <input type="submit" value="Recuperar" class="boton">
</form>

<div class="acciones">
    
    <a href="/">¿Ya tienes cuenta? Inicia seción</a>    
    <a href="/crear-cuenta">¿Aun no tienes cuenta? Crea una</a>
           
    </div>