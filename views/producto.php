<?php
session_start();

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ProductoController.php';

AuthController::verificarSesion();

function e($valor): string
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$productoController = new ProductoController();
$mensaje = '';
$tipoMensaje = '';
$modoEditar = false;

// Variables según tabla 'producto_regional'
$idProducto = '';
$nombre = '';
$categoria = '';
$region = '';
$precio = '';
$stock = '';
$descripcion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar') {
        $resultado = $productoController->registrar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {
            $nombre = trim($_POST['txtNombre'] ?? '');
            $categoria = $_POST['txtCategoria'] ?? '';
            $region = trim($_POST['txtRegion'] ?? '');
            $precio = trim($_POST['txtPrecio'] ?? '');
            $stock = trim($_POST['txtStock'] ?? '');
            $descripcion = trim($_POST['txtDescripcion'] ?? '');
        }
    }

    if ($accion === 'actualizar') {
        $resultado = $productoController->actualizar((int)$_POST['idProducto'], $_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {
            $modoEditar = true;
            $idProducto = trim($_POST['idProducto'] ?? '');
            $nombre = trim($_POST['txtNombre'] ?? '');
            $categoria = $_POST['txtCategoria'] ?? '';
            $region = trim($_POST['txtRegion'] ?? '');
            $precio = trim($_POST['txtPrecio'] ?? '');
            $stock = trim($_POST['txtStock'] ?? '');
            $descripcion = trim($_POST['txtDescripcion'] ?? '');
        }
    }

    if ($accion === 'eliminar') {
        $idEliminar = (int)($_POST['idProducto'] ?? 0);
        $resultado = $productoController->eliminar($idEliminar);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $productoEditar = $productoController->obtenerPorId($idEditar);

    if ($productoEditar) {
        $modoEditar = true;
        $idProducto = $productoEditar['id_producto'];
        $nombre = $productoEditar['nombre_producto'];
        $categoria = $productoEditar['categoria'];
        $region = $productoEditar['region_origen'];
        $precio = $productoEditar['precio'];
        $stock = $productoEditar['stock'];
        $descripcion = $productoEditar['descripcion'];
    } else {
        $mensaje = 'Producto no encontrado';
        $tipoMensaje = 'error';
    }
}

$productos = $productoController->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Sistema Regional</title>
    <link rel="stylesheet" href="../assetes/css/cliente.css"> <!-- Reutilizando tu CSS para consistencia -->
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo">
                <h1>Sistema Regional</h1>
            </div>
            <div class="lineaSupDerecha">
                <a href="quienes.php">Quiénes somos</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </section>
        <section class="lineaInferior">
            <nav>
                <ul>
                    <li><a href="home.php">Inicio</a></li>
                    <li><a href="producto.php">Productos</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="pedido.php">Pedidos</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                </ul>
            </nav>
        </section>
    </header>

    <main>
        <aside class="menuVertical">
            <ul>
                <li><a href="home.php">Inicio</a></li>
                <li><a href="producto.php">Productos</a></li>
                <li><a href="cliente.php">Clientes</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </aside>

        <section class="contenido">
            <div class="panel-clientes">
                <div class="encabezado-panel">
                    <h1><?php echo $modoEditar ? 'Editar Producto' : 'Registro de Producto'; ?></h1>
                </div>

                <?php if ($mensaje !== ''): ?>
                    <div class="mensaje <?php echo e($tipoMensaje); ?>">
                        <?php echo e($mensaje); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                    <input type="hidden" name="idProducto" value="<?php echo e($idProducto); ?>">

                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label for="txtNombre">Nombre del Dulce *</label>
                            <input type="text" name="txtNombre" id="txtNombre" maxlength="100" value="<?php echo e($nombre); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtCategoria">Categoría</label>
                            <select name="txtCategoria" id="txtCategoria">
                                <option value="Chocolates" <?php echo $categoria == 'Chocolates' ? 'selected' : ''; ?>>Chocolates</option>
                                <option value="Mermeladas" <?php echo $categoria == 'Mermeladas' ? 'selected' : ''; ?>>Mermeladas</option>
                                <option value="Snacks" <?php echo $categoria == 'Snacks' ? 'selected' : ''; ?>>Snacks</option>
                                <option value="Bebidas" <?php echo $categoria == 'Bebidas' ? 'selected' : ''; ?>>Bebidas</option>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label for="txtRegion">Región de Origen</label>
                            <input type="text" name="txtRegion" id="txtRegion" maxlength="100" value="<?php echo e($region); ?>">
                        </div>
                        <div class="grupo-input">
                            <label for="txtPrecio">Precio (S/.) *</label>
                            <input type="number" step="0.10" name="txtPrecio" id="txtPrecio" value="<?php echo e($precio); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtStock">Stock Inicial *</label>
                            <input type="number" name="txtStock" id="txtStock" value="<?php echo e($stock); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtDescripcion">Descripción</label>
                            <input type="text" name="txtDescripcion" id="txtDescripcion" value="<?php echo e($descripcion); ?>">
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" class="btn-principal">
                            <?php echo $modoEditar ? 'Actualizar Producto' : 'Registrar Producto'; ?>
                        </button>
                        <?php if ($modoEditar): ?>
                            <a href="producto.php" class="btn-secundario">Cancelar</a>
                        <?php else: ?>
                            <button type="reset" class="btn-secundario">Limpiar</button>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="separador"></div>

                <h2>Inventario de Productos (<?php echo count($productos); ?>)</h2>

                <div class="tabla-responsive">
                    <table class="tabla-clientes">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($productos) > 0): ?>
                                <?php foreach ($productos as $p): ?>
                                    <tr>
                                        <td><?php echo e($p['id_producto']); ?></td>
                                        <td><strong><?php echo e($p['nombre_producto']); ?></strong><br><small><?php echo e($p['region_origen']); ?></small></td>
                                        <td><?php echo e($p['categoria']); ?></td>
                                        <td>S/. <?php echo number_format($p['precio'], 2); ?></td>
                                        <td><?php echo e($p['stock']); ?> uds</td>
                                        <td>
                                            <div class="acciones-tabla">
                                                <a href="producto.php?editar=<?php echo e($p['id_producto']); ?>" class="btn-editar">Editar</a>
                                                <form action="" method="post" onsubmit="return confirm('¿Eliminar este producto?');" style="display:inline;">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="idProducto" value="<?php echo e($p['id_producto']); ?>">
                                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="sin-registros">No hay productos registrados</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>