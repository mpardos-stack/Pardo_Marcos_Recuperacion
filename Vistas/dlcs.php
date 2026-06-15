<?php
require_once '../clases/Dlc.php';
require_once '../clases/Videojuego.php';
require_once '../clases/Plataforma.php';

$mensaje = "";
$tipo_mensaje = "";
$dlcAEditar = null;

/************************************
 * Eliminar / Editar
 ************************************/

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {

        $dlc = Dlc::obtenerDlcPorId((int)$_GET['id']);

        if ($dlc && $dlc->eliminarDlc()) {
            $mensaje = "DLC eliminado correctamente.";
            $tipo_mensaje = "exito";
        } else {
            $mensaje = "Error al eliminar el DLC.";
            $tipo_mensaje = "peligro";
        }
    }

    if ($_GET['action'] === 'edit' && isset($_GET['id'])) {
        $dlcAEditar = Dlc::obtenerDlcPorId((int)$_GET['id']);
    }
}

/************************************
 * Crear / Actualizar
 ************************************/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    $juegoBaseId = (int)$_POST['juegoBaseId'];
    $descripcion = trim($_POST['descripcion']);

    $idProducto = !empty($_POST['idProducto'])
        ? (int)$_POST['idProducto']
        : null;

    if (
        empty($titulo) ||
        empty($juegoBaseId) ||
        empty($descripcion)
    ) {

        $mensaje = "Por favor, rellene todos los campos obligatorios.";
        $tipo_mensaje = "peligro";

    } else {

        if ($idProducto) {

            $dlc = new Dlc(
                $titulo,
                $precio,
                $stock,
                $juegoBaseId,
                $descripcion,
                $idProducto
            );

            if ($dlc->actualizarDlc()) {
                $mensaje = "DLC actualizado correctamente.";
                $tipo_mensaje = "exito";

            } else {
                $mensaje = "Error al actualizar el DLC.";
                $tipo_mensaje = "peligro";
            }

        } else {
            $dlc = new Dlc(
                $titulo,
                $precio,
                $stock,
                $juegoBaseId,
                $descripcion
            );

            if ($dlc->crearDlc()) {
                $mensaje = "DLC creado correctamente.";
                $tipo_mensaje = "exito";

            } else {
                $mensaje = "Error al crear el DLC.";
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
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>

<header class="cabecera-vista">

    <a href="../index.php" class="enlace-logo">
        <img src="../img/dawra.png" alt="Logotipo Dawra" class="imagen-logo">
    </a>

    <ul class="menu-navegacion">
        <li>
            <a href="videojuegos.php" class="boton-menu">
                Gestionar Videojuegos
            </a>
        </li>

        <li>
            <a href="dlcs.php"
               class="boton-menu"
               style="background-color: rgba(255,255,255,0.15);">
                Gestionar DLCs
            </a>
        </li>
    </ul>
    <span style="width: 55px;"></span>
</header>

<main>
    <h1 style="margin-bottom:20px;font-size:28px;color:#fff;">
        Panel de DLCs
    </h1>

    <?php if (!empty($mensaje)): ?>
        <article class="alerta alerta-<?= $tipo_mensaje ?>">
            <?= htmlspecialchars($mensaje) ?>
        </article>

    <?php endif; ?>

    <nav class="panel-columnas">
        <section>
            <h2>
                <?= $dlcAEditar ? 'Editar DLC' : 'Añadir DLC' ?>
            </h2>

            <form action="dlcs.php" method="POST">
                <input
                    type="hidden"
                    name="idProducto"
                    value="<?= $dlcAEditar ? $dlcAEditar->getIdProducto() : '' ?>">

                <fieldset>
                    <label>Título del DLC *</label>
                    <input
                        type="text"
                        name="titulo"
                        required
                        value="<?= $dlcAEditar ? htmlspecialchars($dlcAEditar->getTitulo()) : '' ?>">
                </fieldset>

                <fieldset>
                    <label>Juego Base *</label>
                    <select name="juegoBaseId" required>
                        <option value="">
                            Selecciona un videojuego
                        </option>

                        <?php foreach ($videojuegos as $j): ?>
                            <option
                                value="<?= $j->getIdProducto() ?>"
                                <?= ($dlcAEditar && $dlcAEditar->getJuegoBaseId() == $j->getIdProducto()) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($j->getTitulo()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </fieldset>

                <fieldset>
                    <label>Descripción *</label>
                    <textarea
                        name="descripcion"
                        rows="4"
                        required><?= $dlcAEditar ? htmlspecialchars($dlcAEditar->getDescripcion()) : '' ?></textarea>
                </fieldset>

                <fieldset>
                    <label>Precio (€) *</label>
                    <input
                        type="number"
                        name="precio"
                        step="0.01"
                        min="0"
                        required
                        value="<?= $dlcAEditar ? $dlcAEditar->getPrecio() : '0.00' ?>">
                </fieldset>

                <fieldset>
                    <label>Stock *</label>
                    <input
                        type="number"
                        name="stock"
                        min="0"
                        required
                        value="<?= $dlcAEditar ? $dlcAEditar->getStock() : '0' ?>">
                </fieldset>

                <button type="submit" class="boton">
                    Guardar DLC
                </button>

                <?php if ($dlcAEditar): ?>

                    <a href="dlcs.php"
                       class="boton boton-cancelar">
                        Cancelar edición
                    </a>

                <?php endif; ?>
            </form>
        </section>
        <section>

            <h2>Listado de DLCs registrados</h2>

            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Plataforma</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (empty($dlcs)): ?>

                    <tr>
                        <td colspan="4">
                            No hay DLCs registrados.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($dlcs as $d): ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($d->getTitulo()) ?>
                                </strong>
                            </td>

                            <td>
                            <?php
                        $juegoBase = Videojuego::obtenerVideojuegoPorId($d->getJuegoBaseId());

                            if ($juegoBase) {
                                $plataformas = Plataforma::leerPlataformas();

                                foreach ($plataformas as $p) {
                                    if ($p['idPlataforma'] == $juegoBase->getPlataformaId()) {
                                        echo htmlspecialchars($p['nombre']);
                                        break;
                                    }
                                }
                            }
                             ?>
                            </td>

                            <td>
                                <?= number_format($d->getPrecio(), 2) ?> €
                            </td>

                            <td class="acciones-tabla">
                                <a href="dlcs.php?action=edit&id=<?= $d->getIdProducto() ?>"
                                    class="editar">
                                    Editar
                                </a>

                                <a href="dlcs.php?action=delete&id=<?= $d->getIdProducto() ?>"
                                    class="borrar"
                                    onclick="return confirm('¿Seguro que deseas eliminar este DLC?')">
                                    Borrar
                                </a>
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