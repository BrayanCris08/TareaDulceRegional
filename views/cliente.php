<?php
session_start();

require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/ClienteController.php'; // Cambiado a Cliente

AuthController::verificarSesion();

function e($valor): string
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$clienteController = new ClienteController(); // Cambiado a Cliente
$mensaje = '';
$tipoMensaje = '';
$modoEditar = false;

// Variables según tabla 'cliente'
$idCliente = '';
$nombre = '';
$apellido = '';
$dni = '';
$telefono = '';
$direccion = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'registrar') {
        $resultado = $clienteController->registrar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {
            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
        }
    }

    if ($accion === 'actualizar') {
        $resultado = $clienteController->actualizar($_POST);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';

        if (!$resultado['ok']) {
            $modoEditar = true;
            $idCliente = trim($_POST['idCliente'] ?? '');
            $nombre = trim($_POST['txtNombre'] ?? '');
            $apellido = trim($_POST['txtApellido'] ?? '');
            $dni = trim($_POST['txtDni'] ?? '');
            $telefono = trim($_POST['txtTelefono'] ?? '');
            $direccion = trim($_POST['txtDireccion'] ?? '');
            $correo = trim($_POST['txtCorreo'] ?? '');
        }
    }

    if ($accion === 'eliminar') {
        $idEliminar = (int)($_POST['idCliente'] ?? 0);
        $resultado = $clienteController->eliminar($idEliminar);
        $mensaje = $resultado['mensaje'];
        $tipoMensaje = $resultado['ok'] ? 'exito' : 'error';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['editar'])) {
    $idEditar = (int)$_GET['editar'];
    $clienteEditar = $clienteController->obtenerPorId($idEditar);

    if ($clienteEditar) {
        $modoEditar = true;
        $idCliente = $clienteEditar['id_cliente'];
        $nombre = $clienteEditar['nombre'];
        $apellido = $clienteEditar['apellido'];
        $dni = $clienteEditar['dni'];
        $telefono = $clienteEditar['telefono'];
        $direccion = $clienteEditar['direccion'];
        $correo = $clienteEditar['correo'];
    } else {
        $mensaje = 'Cliente no encontrado';
        $tipoMensaje = 'error';
    }
}

$clientes = $clienteController->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Sistema Regional</title>
    <link rel="stylesheet" href="../assetes/css/cliente.css"> <!-- Mantengo tu CSS -->
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo">
                <h1>Sistema Regional BCTECH</h1>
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
                    <h1><?php echo $modoEditar ? 'Editar Cliente' : 'Registro de Cliente'; ?></h1>
                </div>

                <?php if ($mensaje !== ''): ?>
                    <div class="mensaje <?php echo e($tipoMensaje); ?>">
                        <?php echo e($mensaje); ?>
                    </div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>">
                    <input type="hidden" name="idCliente" value="<?php echo e($idCliente); ?>">

                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label for="txtNombre">Nombre *</label>
                            <input type="text" name="txtNombre" id="txtNombre" maxlength="100" value="<?php echo e($nombre); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtApellido">Apellido *</label>
                            <input type="text" name="txtApellido" id="txtApellido" maxlength="100" value="<?php echo e($apellido); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtDni">DNI *</label>
                            <input type="text" name="txtDni" id="txtDni" maxlength="15" value="<?php echo e($dni); ?>" required>
                        </div>
                        <div class="grupo-input">
                            <label for="txtTelefono">Teléfono</label>
                            <input type="text" name="txtTelefono" id="txtTelefono" maxlength="20" value="<?php echo e($telefono); ?>">
                        </div>
                        <div class="grupo-input">
                            <label for="txtCorreo">Correo Electrónico</label>
                            <input type="email" name="txtCorreo" id="txtCorreo" maxlength="100" value="<?php echo e($correo); ?>">
                        </div>
                        <div class="grupo-input">
                            <label for="txtDireccion">Dirección</label>
                            <input type="text" name="txtDireccion" id="txtDireccion" value="<?php echo e($direccion); ?>">
                        </div>
                    </div>

                    <div class="botones-cliente">
                        <button type="submit" class="btn-principal">
                            <?php echo $modoEditar ? 'Actualizar' : 'Registrar'; ?>
                        </button>
                        <?php if ($modoEditar): ?>
                            <a href="cliente.php" class="btn-secundario">Cancelar</a>
                        <?php else: ?>
                            <button type="reset" class="btn-secundario">Limpiar</button>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="separador"></div>

                <h2>Listado de Clientes (<?php echo count($clientes); ?>)</h2>

                <div class="tabla-responsive">
                    <table class="tabla-clientes">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>DNI</th>
                                <th>Nombre Completo</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($clientes) > 0): ?>
                                <?php foreach ($clientes as $c): ?>
                                    <tr>
                                        <td><?php echo e($c['id_cliente']); ?></td>
                                        <td><?php echo e($c['dni']); ?></td>
                                        <td><?php echo e($c['nombre'] . ' ' . $c['apellido']); ?></td>
                                        <td><?php echo e($c['telefono'] ?? '-'); ?></td>
                                        <td><?php echo e($c['correo'] ?? '-'); ?></td>
                                        <td>
                                            <div class="acciones-tabla">
                                                <a href="cliente.php?editar=<?php echo e($c['id_cliente']); ?>" class="btn-editar">Editar</a>
                                                <form action="" method="post" onsubmit="return confirm('¿Eliminar este cliente?');" style="display:inline;">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="idCliente" value="<?php echo e($c['id_cliente']); ?>">
                                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="sin-registros">No hay clientes registrados</td>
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