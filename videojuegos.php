<?php
require_once '../clases/Videojuego.php';
require_once '../clases/Genero.php';
require_once '../clases/Plataforma.php';

$mensaje = "";
$tipo_mensaje = "";
$videojuegoAEditar = null;

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $juego = Videojuego::obtenerVideojuegoPorId((int)$_GET['id']);
        if ($juego && $juego->eliminarVideojuego()) {
            $mensaje = "Videojuego eliminado con éxito.";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = "Error al eliminar el videojuego.";
            $tipo_mensaje = "peligro";
        }
    }
    if ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        $videojuegoAEditar = Videojuego::obtenerVideojuegoPorId((int)$_GET['id']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    $desarrolladora = trim($_POST['desarrolladora']);
    $añoLanzamiento = (int)$_POST['anio'];
    $generoId = (int)$_POST['generoId'];
    $plataformaId = (int)$_POST['plataformaId'];
    $idProducto = !empty($_POST['idProducto']) ? (int)$_POST['idProducto'] : null;

    if (empty($titulo) || empty($desarrolladora) || empty($generoId) || empty($plataformaId)) {
        $mensaje = "Por favor, rellene todos los campos obligatorios.";
        $tipo_mensaje = "peligro";
    } else {
        if ($idProducto) {
            $juego = new Videojuego($titulo, $precio, $stock, $desarrolladora, $añoLanzamiento, $generoId, $plataformaId, $idProducto);
            if ($juego->actualizarVideojuego()) {
                $mensaje = "Videojuego actualizado con éxito.";
                $tipo_mensaje = "exito";
            } else {
                $mensaje = "Error al actualizar el videojuego.";
                $tipo_mensaje = "peligro";
            }
        } else {
            $juego = new Videojuego($titulo, $precio, $stock, $desarrolladora, $añoLanzamiento, $generoId, $plataformaId);
            if ($juego->crearVideojuego()) {
                $mensaje = "Videojuego guardado con éxito.";
                $tipo_mensaje = "exito";
            } else {
                $mensaje = "Error al guardar el videojuego.";
                $tipo_mensaje = "peligro";
            }
        }
    }
}

$videojuegos = Videojuego::leerVideojuegos();
$generos = Genero::leerGeneros();
$plataformas = Plataforma::leerPlataformas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Videojuegos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <header class="cabecera-vista">
        <a href="../index.php" class="enlace-logo">
            <img src="../img/dawra.png" alt="Logotipo Dawra" class="imagen-logo">
        </a>

        <ul class="menu-navegacion">
            <li><a href="videojuegos.php" class="boton-menu" style="background-color: rgba(255, 255, 255, 0.15);">Gestionar Videojuegos</a></li>
            <li><a href="dlcs.php" class="boton-menu">Gestionar DLCs</a></li>
        </ul>

        <span style="width: 55px;"></span>
    </header>

    <main>
        <h1 style="margin-bottom: 20px; font-size: 28px; color: #fff;">Panel de Videojuegos</h1>

        <?php if (!empty($mensaje)): ?>
            <article class="alerta alerta-<?= $tipo_mensaje ?>"><?= $mensaje ?></article>
        <?php endif; ?>

        <nav class="panel-columnas">
            <section>
                <h2><?= $videojuegoAEditar ? 'Editar Videojuego' : 'Añadir Videojuego' ?></h2>
                <form action="videojuegos.php" method="POST">
                    <input type="hidden" name="idProducto" value="<?= $videojuegoAEditar ? $videojuegoAEditar->getIdProducto() : '' ?>">
                    
                    <fieldset>
                        <label>Título del videojuego *</label>
                        <input type="text" name="titulo" required value="<?= $videojuegoAEditar ? htmlspecialchars($videojuegoAEditar->getTitulo()) : '' ?>">
                    </fieldset>

                    <fieldset>
                        <label>Desarrolladora *</label>
                        <input type="text" name="desarrolladora" required value="<?= $videojuegoAEditar ? htmlspecialchars($videojuegoAEditar->getDesarrolladora()) : '' ?>">
                    </fieldset>

                    <fieldset>
                        <label>Año de Lanzamiento *</label>
                        <input type="number" name="anio" required value="<?= $videojuegoAEditar ? $videojuegoAEditar->getAñoLanzamiento() : date('Y') ?>">
                    </fieldset>

                    <fieldset>
                        <label>Género *</label>
                        <select name="generoId" required>
                            <option value="">Selecciona un género</option>
                            <?php foreach($generos as $g): ?>
                                <option value="<?= $g->getIdGenero() ?>" <?= ($videojuegoAEditar && $videojuegoAEditar->getGeneroId() == $g->getIdGenero()) ? 'selected' : '' ?>><?= htmlspecialchars($g->getNombre()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <fieldset>
                        <label>Plataforma *</label>
                        <select name="plataformaId" required>
                            <option value="">Selecciona una plataforma</option>
                            <?php foreach($plataformas as $p): ?>
                                <option value="<?= $p['idPlataforma'] ?>" <?= ($videojuegoAEditar && $videojuegoAEditar->getPlataformaId() == $p['idPlataforma']) ? 'selected' : '' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <fieldset>
                        <label>Precio (€) *</label>
                        <input type="number" name="precio" step="0.01" min="0" required value="<?= $videojuegoAEditar ? $videojuegoAEditar->getPrecio() : '0.00' ?>">
                    </fieldset>

                    <fieldset>
                        <label>Stock disponible *</label>
                        <input type="number" name="stock" min="0" required value="<?= $videojuegoAEditar ? $videojuegoAEditar->getStock() : '0' ?>">
                    </fieldset>

                    <button type="submit" class="boton">Guardar Videojuego</button>
                    <?php if($videojuegoAEditar): ?>
                        <a href="videojuegos.php" class="boton boton-cancelar">Cancelar Edición</a>
                    <?php endif; ?>
                </form>
            </section>

            <section>
                <h2>Listado de Videojuegos Registrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Desarrolladora</th>
                            <th>Año</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($videojuegos)): ?>
                            <tr><td colspan="5">No hay videojuegos registrados en el sistema.</td></tr>
                        <?php else: ?>
                            <?php foreach($videojuegos as $v): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($v->getTitulo()) ?></strong></td>
                                    <td><?= htmlspecialchars($v->getDesarrolladora()) ?></td>
                                    <td><?= $v->getAñoLanzamiento() ?></td>
                                    <td><?= number_format($v->getPrecio(), 2) ?> €</td>
                                    <td class="acciones-tabla">
                                        <a href="videojuegos.php?action=edit&id=<?= $v->getIdProducto() ?>" class="editar">Editar</a>
                                        <a href="videojuegos.php?action=delete&id=<?= $v->getIdProducto() ?>" onclick="return confirm('¿Seguro que deseas eliminar este videojuego?')" class="borrar">Borrar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </nav>
    </main>
</body>
</html>