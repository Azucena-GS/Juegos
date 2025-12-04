<?php include "conexion.php"; ?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><title>CRUD SP</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"></head><body>
<div class="container mt-4"><h2 class="text-center">CRUD con Procedimientos Almacenados</h2>
<button class="btn btn-success mb-3" data-toggle="modal" data-target="#modalAgregar">AGREGAR NUEVO</button>
<table class="table table-bordered table-striped"><thead><tr>
<th>ID</th><th>Nombre</th><th>Año</th><th>Juego</th><th>Editar</th><th>Eliminar</th>
</tr></thead><tbody>
<?php $sql=$conexion->query("SELECT * FROM productos");
while($f=$sql->fetch_assoc()){ ?>
<tr>
<td><?= $f['id'] ?></td>
<td><?= $f['nombre'] ?></td>
<td><?= $f['anio'] ?></td>
<td><?= $f['juego'] ?></td>
<td><button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditar"
onclick="editar(<?= $f['id'] ?>,'<?= $f['nombre'] ?>',<?= $f['anio'] ?>,'<?= $f['juego'] ?>')">Editar</button></td>
<td><a class="btn btn-danger btn-sm" href="eliminar.php?id=<?= $f['id'] ?>" onclick="return confirm('¿Seguro?');">Eliminar</a></td>
</tr><?php } ?></tbody></table></div>

<!-- modal agregar -->
<div class="modal fade" id="modalAgregar"><div class="modal-dialog">
<form action="insertar.php" method="POST" class="modal-content">
<div class="modal-header"><h5>Agregar</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
<div class="modal-body">
<input name="nombre" class="form-control mb-2" placeholder="Nombre" required>
<input name="año" type="number" class="form-control mb-2" placeholder="Año" required>
<input name="juego" class="form-control mb-2" placeholder="Juego" required>
</div>
<div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Cerrar</button><button class="btn btn-primary">Agregar</button></div>
</form></div></div>

<!-- modal editar -->
<div class="modal fade" id="modalEditar"><div class="modal-dialog">
<form action="editar.php" method="POST" class="modal-content">
<div class="modal-header"><h5>Editar</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
<div class="modal-body">
<input type="hidden" name="id" id="editId">
<input name="nombre" id="editNombre" class="form-control mb-2" required>
<input name="año" id="editAnio" type="number" class="form-control mb-2" required>
<input name="juego" id="editJuego" class="form-control mb-2" required>
</div>
<div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Cerrar</button><button class="btn btn-primary">Actualizar</button></div>
</form></div></div>

<script>
function editar(id,nombre,anio,juego){
 document.getElementById("editId").value=id;
 document.getElementById("editNombre").value=nombre;
 document.getElementById("editAnio").value=anio;
 document.getElementById("editJuego").value=juego;
}
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
