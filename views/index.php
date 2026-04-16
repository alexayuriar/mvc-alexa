<h2>Sistema MVC - Alexa  Karyme Yuriar Saracco</h2>

<form method="POST">
<input name="nombre" placeholder="Nombre"><br>
<input name="descripcion" placeholder="Descripción"><br>
<input name="existencia" type="number"><br>
<input name="precio" type="number"><br>
<button>Guardar</button>
</form>

<h2>Lista</h2>
<table border="1">
<?php foreach($productos as $p): ?>
<tr>
<td><?= $p['nombre'] ?></td>
<td><a href="?eliminar=<?= $p['id'] ?>">Eliminar</a></td>
</tr>
<?php endforeach; ?>
</table>