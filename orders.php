<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['action'])) {
    $orderId = (int)$_POST['order_id'];
    $action = $_POST['action'];

    $stmt = $pdo->prepare('SELECT o.*, u.username AS client_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?');
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if ($order) {
        if ($action === 'set_status' && isset($_POST['new_status'])) {
            $newStatus = $_POST['new_status'];
            $allowed = [];
            if ($user['role_name'] === 'Chef') {
                $allowed = ['Preparing', 'Ready to serve'];
            } elseif ($user['role_name'] === 'Waiter') {
                $allowed = ['Served'];
            } elseif ($user['role_name'] === 'Administrator') {
                $allowed = ['Pending', 'Preparing', 'Ready to serve', 'Served'];
            }
            if (in_array($newStatus, $allowed, true)) {
                $update = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
                $update->execute([$newStatus, $orderId]);
                $_SESSION['flash']['success'] = 'Estado actualizado.';
            } else {
                $_SESSION['flash']['error'] = 'No tienes permiso para ese cambio de estado.';
            }
        }
    }
    header('Location: orders.php');
    exit;
}

$where = '';
$params = [];
if ($user['role_name'] === 'Client') {
    $where = 'WHERE o.user_id = ?';
    $params[] = $user['id'];
} elseif ($user['role_name'] === 'Waiter') {
    $where = 'WHERE o.waiter_id = ? OR o.waiter_id IS NULL';
    $params[] = $user['id'];
}

$query = "SELECT o.*, d.name AS dish_name, u.username AS client_name, w.username AS waiter_name
FROM orders o
JOIN dishes d ON o.dish_id = d.id
JOIN users u ON o.user_id = u.id
LEFT JOIN users w ON o.waiter_id = w.id $where
ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Pedidos</h4>
                <p class="card-text">Visualiza y administra los pedidos según tu rol.</p>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Plato</th>
                <th>Cliente</th>
                <th>Camarero</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center">No hay pedidos disponibles.</td></tr>
            <?php endif; ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['dish_name']) ?></td>
                    <td><?= htmlspecialchars($order['client_name']) ?></td>
                    <td><?= htmlspecialchars($order['waiter_name'] ?? 'Sin asignar') ?></td>
                    <td><?= $order['quantity'] ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($order['status']) ?></span></td>
                    <td><?= htmlspecialchars($order['created_at']) ?></td>
                    <td>
                        <?php if ($user['role_name'] === 'Chef' && in_array($order['status'], ['Pending','Preparing'], true)): ?>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="action" value="set_status">
                                <select name="new_status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                    <option value="">Actualizar</option>
                                    <option value="Preparing">En preparación</option>
                                    <option value="Ready to serve">Listo para servir</option>
                                </select>
                            </form>
                        <?php elseif ($user['role_name'] === 'Waiter' && $order['status'] === 'Ready to serve'): ?>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="action" value="set_status">
                                <input type="hidden" name="new_status" value="Served">
                                <button type="submit" class="btn btn-sm btn-success">Entregado</button>
                            </form>
                        <?php elseif ($user['role_name'] === 'Administrator'): ?>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <input type="hidden" name="action" value="set_status">
                                <select name="new_status" class="form-select form-select-sm d-inline w-auto" onchange="this.form.submit()">
                                    <option value="">Actualizar</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Preparing">Preparing</option>
                                    <option value="Ready to serve">Ready to serve</option>
                                    <option value="Served">Served</option>
                                </select>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">Sin acciones</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
