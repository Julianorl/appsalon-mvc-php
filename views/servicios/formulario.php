<div class="campo">
    <label for="nombre">Nombre</label>
    <input
        type="text"
        id="nombre"
        placeholder="Nombre de servicio" ;
        name="nombre" ; 
        value="<?php echo $servicio->nombre?>"/>
</div>
<div class="campo">
    <label for="precio">Precio</label>
    <input
        type="number"
        id="precio"
        placeholder="precio";
        name="precio"
        value="<?php echo $servicio->precio?>"
        step="5000"
        min="10000"/>
</div>