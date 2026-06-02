<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
requireRole('Administrator');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_dish') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = number_format((float)($_POST['price'] ?? 0), 2, '.', '');
        if ($name === '' || $price <= 0) {
            $_SESSION['flash']['error'] = 'Nombre y precio son obligatorios.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO dishes (name, description, price) VALUES (?, ?, ?)');
            $stmt->execute([$name, $description, $price]);
            $_SESSION['flash']['success'] = 'Plato agregado correctamente.';
        }
        header('Location: admin.php');
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] === 'delete_dish' && isset($_POST['dish_id'])) {
        $stmt = $pdo->prepare('DELETE FROM dishes WHERE id = ?');
        $stmt->execute([(int)$_POST['dish_id']]);
        $_SESSION['flash']['success'] = 'Plato eliminado.';
        header('Location: admin.php');
        exit;
    }
}

$dishes = $pdo->query('SELECT * FROM dishes ORDER BY name')->fetchAll();
$users = $pdo->query('SELECT u.id, u.username, u.email, r.name AS role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY r.id, u.username')->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Administrar menú</h4>
                <form method="post">
                    <input type="hidden" name="action" value="add_dish">
                    <div class="mb-3">
                        <label class="form-label">Nombre del plato</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" name="price" required>
                    </div>
                    <button type="submit" class="btn btn-success">Agregar plato</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Usuarios</h4>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role_name']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Platos existentes</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Precio</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dishes as $dish): ?>
                                <tr>
                                    <td><?= htmlspecialchars($dish['name']) ?></td>
                                    <td><?= htmlspecialchars($dish['description']) ?></td>
                                    <td>$<?= number_format($dish['price'], 2) ?></td>
                                    <td>
                                        <form method="post" onsubmit="return confirm('Eliminar este plato?');">
                                            <input type="hidden" name="action" value="delete_dish">
                                            <input type="hidden" name="dish_id" value="<?= $dish['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
