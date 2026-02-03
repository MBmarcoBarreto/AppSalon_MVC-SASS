<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el siguiente formulario para crear una cuenta</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; ?>

<form action="/crear-cuenta" method="post" class="formulario">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" placeholder="tu nombre" value="<?php echo s($usuarios->nombre) ?>">
    </div>
    <div class="campo">
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" placeholder="tu apellido" value="<?php echo s($usuarios->apellido) ?>">
    </div>
    <div class="campo">
        <label for="telefono">Telefono</label>
        <input type="tel" name="telefono" id="telefono" placeholder="tu telefono" value="<?php echo s($usuarios->telefono) ?>">
    </div>
    <div class="campo">
        <label for="email">E-mail</label>
        <input type="email" name="email" id="email" placeholder="tu email" value="<?php echo s($usuarios->email) ?>">
    </div>
     <div class="campo">
        <label for="password">password</label>
       <input type="password" name="password" id="password" placeholder="tu password">
    </div>

    <input type="submit" value="Crear cuenta" class="boton">
</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta ? Inicia Sesion</a>
    <a href="/olvide">¿Olvidaste tu password?</a>
</div>
