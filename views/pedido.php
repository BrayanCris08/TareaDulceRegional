<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
require_once __DIR__ . '/../controller/PedidoController.php';
require_once __DIR__ . '/../controller/ClienteController.php';
require_once __DIR__ . '/../controller/ProductoController.php';

AuthController::verificarSesion();

function e($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$pedidoCtrl = new PedidoController();
$clienteCtrl = new ClienteController();
$productoCtrl = new ProductoController();

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
        $res = $pedidoCtrl->registrar($_POST);
        $mensaje = $res['mensaje'];
        $tipoMensaje = $res['ok'] ? 'exito' : 'error';
    }
    if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {
        $res = $pedidoCtrl->eliminar((int)$_POST['idPedido']);
        $mensaje = $res['mensaje'];
        $tipoMensaje = $res['ok'] ? 'exito' : 'error';
    }
}

$pedidos = $pedidoCtrl->listar();
$clientes = $clienteCtrl->listar();
$productos = $productoCtrl->listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos - Doña Solina</title>
    <link rel="stylesheet" href="../assetes/css/cliente.css">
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
                <h1>Registro de Pedidos</h1>

                <?php if ($mensaje): ?>
                    <div class="mensaje <?= $tipoMensaje ?>"><?= e($mensaje) ?></div>
                <?php endif; ?>

                <form action="" method="post" class="form-cliente">
                    <input type="hidden" name="accion" value="registrar">
                    <div class="grid-formulario">
                        <div class="grupo-input">
                            <label>Cliente *</label>
                            <select name="idCliente" required>
                                <option value="">Seleccione Cliente</option>
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['id_cliente'] ?>"><?= e($c['nombre'].' '.$c['apellido']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Producto *</label>
                            <select name="idProducto" required>
                                <option value="">Seleccione Producto</option>
                                <?php foreach($productos as $p): ?>
                                    <option value="<?= $p['id_producto'] ?>"><?= e($p['nombre_producto']) ?> - S/. <?= $p['precio'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grupo-input">
                            <label>Cantidad *</label>
                            <input type="number" name="txtCantidad" min="1" required>
                        </div>
                        <div class="grupo-input">
                            <label>Total (S/.) *</label>
                            <input type="number" step="0.01" name="txtTotal" required>
                        </div>
                        <div class="grupo-input">
                            <label>Estado</label>
                            <select name="txtEstado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Pagado">Pagado</option>
                                <option value="Entregado">Entregado</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn-principal">Guardar Pedido</button>
                </form>

                <div class="separador"></div>

                <h2>Historial de Compras</h2>
                <div class="tabla-responsive">
                    <table class="tabla-clientes">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Producto</th>
                                <th>Cant.</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedidos as $ped): ?>
                            <tr>
                                <td><?= date('d/m/Y', strtotime($ped['fecha_pedido'])) ?></td>
                                <td><?= e($ped['cliente_nombre'].' '.$ped['cliente_apellido']) ?></td>
                                <td><?= e($ped['producto_nombre']) ?></td>
                                <td><?= $ped['cantidad'] ?></td>
                                <td>S/. <?= number_format($ped['total'], 2) ?></td>
                                <td><span class="badge"><?= $ped['estado_pedido'] ?></span></td>
                                <td>
                                    <form action="" method="post" onsubmit="return confirm('¿Eliminar pedido?');">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="idPedido" value="<?= $ped['id_pedido'] ?>">
                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</body>
</html>