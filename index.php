<?php
require_once 'classes/Biblioteca.php';
$biblioteca = new Biblioteca();
$action = $_GET['action'] ?? 'libros';

if (isset($_POST['guardar_libro'])) {
    $biblioteca->agregarLibro(new Libro($_POST['titulo'], $_POST['autor'], $_POST['isbn'], $_POST['cantidad']));
    header("Location:index.php?action=libros"); exit;
}
if (isset($_POST['editar_libro'])) {
    $biblioteca->editarLibro($_POST['id'], ["titulo"=>$_POST['titulo'], "autor"=>$_POST['autor'], "isbn"=>$_POST['isbn'], "cantidad"=>$_POST['cantidad']]);
    header("Location:index.php?action=libros"); exit;
}
if (isset($_GET['eliminar_libro'])) {
    $biblioteca->eliminarLibro($_GET['eliminar_libro']);
    header("Location:index.php?action=libros"); exit;
}
if (isset($_POST['guardar_usuario'])) {
    $biblioteca->agregarUsuario(new Usuario($_POST['nombre'], $_POST['email'], $_POST['telefono']));
    header("Location:index.php?action=usuarios"); exit;
}
if (isset($_POST['editar_usuario'])) {
    $biblioteca->editarUsuario($_POST['id'], ["nombre"=>$_POST['nombre'], "email"=>$_POST['email'], "telefono"=>$_POST['telefono']]);
    header("Location:index.php?action=usuarios"); exit;
}
if (isset($_GET['eliminar_usuario'])) {
    $biblioteca->eliminarUsuario($_GET['eliminar_usuario']);
    header("Location:index.php?action=usuarios"); exit;
}
if (isset($_POST['prestar_libro'])) {
    $biblioteca->prestarLibro($_POST['libro_id'], $_POST['usuario_id']);
    header("Location:index.php?action=prestamos"); exit;
}
if (isset($_GET['devolver'])) {
    $biblioteca->devolverLibro($_GET['devolver']);
    header("Location:index.php?action=prestamos"); exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Biblioteca Mini-App</title>
<style>
body{font-family:Arial;background:#f5f5f5;margin:20px;}
.container{max-width:1000px;margin:auto;background:white;padding:25px;border-radius:10px;}
nav{background:#007bff;padding:12px;border-radius:5px;}
nav a{color:white;margin-right:20px;text-decoration:none;font-weight:bold;}
input,select,button{padding:8px;margin:5px;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{border:1px solid #ddd;padding:10px;}
th{background:#eee;}
.btn{padding:5px 10px;color:white;text-decoration:none;border-radius:4px;}
.edit{background:#ffc107;color:black;}
.delete{background:#dc3545;}
</style>
</head>
<body>
<div class="container">
<h1>Biblioteca Mini-App</h1>
<nav>
<a href="?action=libros">Libros</a>
<a href="?action=usuarios">Usuarios</a>
<a href="?action=prestamos">Préstamos</a>
</nav>

<?php if($action=="libros"): ?>
<h2>Catálogo de Libros</h2>
<?php if(isset($_GET['editar_libro'])): $libroEditar = $biblioteca->buscarLibro($_GET['editar_libro']); ?>
<h3>Editar libro</h3>
<form method="POST">
<input type="hidden" name="id" value="<?= $libroEditar['id'] ?>">
<input name="titulo" value="<?= $libroEditar['titulo'] ?>">
<input name="autor" value="<?= $libroEditar['autor'] ?>">
<input name="isbn" value="<?= $libroEditar['isbn'] ?>">
<input type="number" name="cantidad" value="<?= $libroEditar['cantidad'] ?>">
<button name="editar_libro">Actualizar</button>
</form>
<?php endif; ?>

<h3>Agregar libro</h3>
<form method="POST">
<input name="titulo" placeholder="Título" required>
<input name="autor" placeholder="Autor" required>
<input name="isbn" placeholder="ISBN">
<input type="number" name="cantidad" value="1">
<button name="guardar_libro">Guardar</button>
</form>

<table>
<tr><th>ID</th><th>Título</th><th>Autor</th><th>Estado</th><th>Cantidad</th><th>Acciones</th></tr>
<?php foreach($biblioteca->obtenerLibros() as $libro): ?>
<tr>
<td><?= $libro['id'] ?></td>
<td><?= htmlspecialchars($libro['titulo']) ?></td>
<td><?= htmlspecialchars($libro['autor']) ?></td>
<td><?= $libro['cantidad'] > 0 ? "Disponible" : "Prestado" ?></td>
<td><?= $libro['cantidad'] ?></td>
<td>
<a class="btn edit" href="?action=libros&editar_libro=<?= $libro['id'] ?>">Editar</a>
<a class="btn delete" href="?eliminar_libro=<?= $libro['id'] ?>" onclick="return confirm('¿Eliminar libro?')">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<?php if($action=="usuarios"): ?>
<h2>Usuarios</h2>
<?php if(isset($_GET['editar_usuario'])): $usuarioEditar = $biblioteca->buscarUsuario($_GET['editar_usuario']); ?>
<h3>Editar usuario</h3>
<form method="POST">
<input type="hidden" name="id" value="<?= $usuarioEditar['id'] ?>">
<input name="nombre" value="<?= $usuarioEditar['nombre'] ?>">
<input name="email" value="<?= $usuarioEditar['email'] ?>">
<input name="telefono" value="<?= $usuarioEditar['telefono'] ?>">
<button name="editar_usuario">Actualizar</button>
</form>
<?php endif; ?>

<h3>Agregar usuario</h3>
<form method="POST">
<input name="nombre" placeholder="Nombre" required>
<input name="email" placeholder="Email" required>
<input name="telefono" placeholder="Teléfono">
<button name="guardar_usuario">Guardar</button>
</form>

<table>
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
<?php foreach($biblioteca->obtenerUsuarios() as $usuario): ?>
<tr>
<td><?= $usuario['id'] ?></td>
<td><?= htmlspecialchars($usuario['nombre']) ?></td>
<td><?= htmlspecialchars($usuario['email']) ?></td>
<td>
<a class="btn edit" href="?action=usuarios&editar_usuario=<?= $usuario['id'] ?>">Editar</a>
<a class="btn delete" href="?eliminar_usuario=<?= $usuario['id'] ?>" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<?php if($action=="prestamos"): ?>
<h2>Registrar préstamo</h2>
<form method="POST">
<select name="libro_id">
<?php foreach($biblioteca->obtenerLibros() as $libro): ?>
<?php if($libro['cantidad'] > 0): ?>
<option value="<?= $libro['id'] ?>"><?= $libro['titulo'] ?></option>
<?php endif; ?>
<?php endforeach; ?>
</select>

<select name="usuario_id">
<?php foreach($biblioteca->obtenerUsuarios() as $usuario): ?>
<option value="<?= $usuario['id'] ?>"><?= $usuario['nombre'] ?></option>
<?php endforeach; ?>
</select>
<button name="prestar_libro">Prestar</button>
</form>

<h2>Préstamos activos</h2>
<table>
<tr><th>ID</th><th>Libro</th><th>Usuario</th><th>Fecha</th><th>Acción</th></tr>
<?php foreach($biblioteca->obtenerPrestamosActivos() as $prestamo): ?>
<tr>
<td><?= $prestamo['id'] ?></td>
<td><?= $prestamo['titulo'] ?></td>
<td><?= $prestamo['nombre'] ?></td>
<td><?= $prestamo['fecha_prestamo'] ?></td>
<td><a class="btn delete" href="?devolver=<?= $prestamo['id'] ?>">Devolver</a></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</body>
</html>