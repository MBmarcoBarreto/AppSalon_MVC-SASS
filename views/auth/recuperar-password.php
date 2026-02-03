<h1 class="nombre-pagina">Restrablecer password</h1>
<p class="descripcion-pagina">Ingrese su nuevo password a continuacion</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; ?>

<?php if ($error) return; ?>
<form method="post" class="formulario">
    <div class="campo">
        <label for="password">password</label>
       <input type="password" name="password" id="password" placeholder="tu password">
    </div>
    <input type="submit" value="Guardar nuevo password" class="boton">
</form>

<div class="acciones">
     <a href="/">¿Ya tienes una cuenta ? Inicia Sesion</a>
    <a href="/crear-cuenta">¿Aun no tienes una cuenta? Crear una</a>
</div>