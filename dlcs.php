<?php
require_once '../clases/Dlc.php';
require_once '../clases/Videojuego.php';

$mensaje = "";
$tipo_mensaje = "";
$dlcAEditar = null;

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $dlc = Dlc::obtenerDlcPorId((int)$_GET['id']);
        if ($dlc && $dlc->eliminarDlc()) {
            $mensaje = "DLC eliminado correctamente.";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = "Error al intentar eliminar el DLC.";
            $tipo_mensaje = "peligro";
        }
    }
    if ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        $dlcAEditar = Dlc::obtenerDlcPorId((int)$_GET['id']);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    $juegoBaseId = (int)$_POST['juegoBaseId'];
    $descripcion = trim($_POST['descripcion']);
    $idProducto = !empty($_POST['idProducto']) ? (int)$_POST['idProducto'] : null;

    if (empty($titulo) || empty($juegoBaseId) || empty($descripcion)) {
        $mensaje = "Por favor, rellene todos los campos obligatorios.";
        $tipo_mensaje = "peligro";
    } elseif ($precio < 0 || $stock < 0) {
        $mensaje = "Valores de precio o stock no válidos.";
        $tipo_mensaje = "peligro";
    } else {
        if ($idProducto) {
            $dlc = new Dlc($titulo, $precio, $stock, $juegoBaseId, $descripcion, $idProducto);
            if ($dlc->actualizarDlc()) {
                $mensaje = "DLC modificado exitosamente.";
                $tipo_mensaje = "exito";
            } else {
                $mensaje = "Fallo al actualizar el DLC.";
                $tipo_mensaje = "peligro";
            }
        } else {
            $dlc = new Dlc($titulo, $precio, $stock, $juegoBaseId, $descripcion);
            if ($dlc->crearDlc()) {
                $mensaje = "Nuevo DLC añadido al catálogo.";
                $tipo_mensaje = "exito";
            } else {
                $mensaje = "Fallo al guardar el DLC.";
                $tipo_mensaje = "peligro";
            }
        }
    }
}

$dlcs = Dlc::leerDlcs();
$videojuegos = Videojuego::leerVideojuegos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de DLCs</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main>
        <header>
            <h1>Panel de Extensiones y DLCs</h1>
            <a href="index.php" class="boton boton-cancelar">Volver al Inicio</a>
        </header>

        <?php if (!empty($mensaje)): ?>
            <article class="alerta alerta-<?= $tipo_mensaje ?>"><?= $mensaje ?></article>
        <?php endif; ?>

        <nav class="panel-columnas">
            <section>
                <h2><?= $dlcAEditar ? 'Editar Contenido' : 'Añadir Nuevo DLC' ?></h2>
                <form action="dlcs.php" method="POST">
                    <input type="hidden" name="idProducto" value="<?= $dlcAEditar ? $dlcAEditar->getIdProducto() : '' ?>">

                    <fieldset>
                        <label>Título del DLC *</label>
                        <input type="text" name="titulo" required value="<?= $dlcAEditar ? htmlspecialchars($dlcAEditar->getTitulo()) : '' ?>">
                    </fieldset>

                    <fieldset>
                        <label>Videojuego Asociado (Juego Base) *</label>
                        <select name="juegoBaseId" required>
                            <option value="">Selecciona el juego correspondiente</option>
                            <?php foreach($videojuegos as $j): ?>
                                <option value="<?= $j->getIdProducto() ?>" <?= ($dlcAEditar && $dlcAEditar->getJuegoBaseId() == $j->getIdProducto()) ? 'selected' : '' ?>><?= htmlspecialchars($j->getTitulo()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </fieldset>

                    <fieldset>
                        <label>Descripción del contenido *</label>
                        <textarea name="descripcion" rows="4" required><?= $dlcAEditar ? htmlspecialchars($dlcAEditar->getDescripcion()) : '' ?></textarea>
                    </fieldset>

                    <fieldset>
                        <label>Precio (€) *</label>
                        <input type="number" name="precio" step="0.01" min="0" required value="<?= $dlcAEditar ? $dlcAEditar->getPrecio() : '0.00' ?>">
                    </fieldset>

                    <fieldset>
                        <label>Stock disponible *</label>
                        <input type="number" name="stock" min="0" required value="<?= $dlcAEditar ? $dlcAEditar->getStock() : '0' ?>">
                    </fieldset>

                    <button type="submit" class="boton boton-exito">Guardar DLC</button>
                    <?php if($dlcAEditar): ?>
                        <a href="dlcs.php" class="boton boton-cancelar">Cancelar</a>
                    <?php endif; ?>
                </form>
            </section>

            <section>
                <h2>Listado de DLCs Registrados</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Título del DLC</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dlcs)): ?>
                            <tr><td colspan="4">No hay extensiones DLC registradas.</td></tr>
                        <?php else: ?>
                            <?php foreach($dlcs as $d): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($d->getTitulo()) ?></strong></td>
                                    <td><?= htmlspecialchars(substr($d->getDescripcion(), 0, 60)) ?>...</td>
                                    <td><?= number_format($d->getPrecio(), 2) ?> €</td>
                                    <td class="acciones-tabla">
                                        <a href="dlcs.php?action=edit&id=<?= $d->getIdProducto() ?>" class="editar">Editar</a>
                                        <a href="dlcs.php?action=delete&id=<?= $d->getIdProducto() ?>" onclick="return confirm('¿Eliminar este contenido adicional?')" class="borrar">Borrar</a>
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