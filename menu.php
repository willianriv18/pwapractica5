<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$user = currentUser();

$clients = [];
if ($user['role_name'] === 'Waiter') {
    $stmt = $pdo->query('SELECT id, username FROM users WHERE role_id = 4 ORDER BY username');
    $clients = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dish_id'], $_POST['quantity'])) {
    $dishId = (int)$_POST['dish_id'];
    $quantity = max(1, (int)$_POST['quantity']);
    $clientId = $user['role_name'] === 'Waiter' ? (int)($_POST['client_id'] ?? 0) : $user['id'];
    if ($clientId <= 0) {
        $_SESSION['flash']['error'] = 'Seleccione un cliente válido.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO orders(user_id, waiter_id, dish_id, quantity) VALUES (?, ?, ?, ?)');
        $stmt->execute([$clientId, $user['role_name'] === 'Waiter' ? $user['id'] : null, $dishId, $quantity]);
        $_SESSION['flash']['success'] = 'Pedido creado correctamente.';
        header('Location: orders.php');
        exit;
    }
}

$dishes = $pdo->query('SELECT * FROM dishes ORDER BY name')->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title">Menú del Restaurante</h4>
                <p class="card-text">Seleccione un plato y realice una orden según su rol.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <?php foreach ($dishes as $dish): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($dish['name']) ?></h5>
                    <p class="card-text flex-grow-1"><?= htmlspecialchars($dish['description']) ?></p>
                    <p class="fw-bold">Precio: $<?= number_format($dish['price'], 2) ?></p>
                    <?php if ($user['role_name'] !== 'Chef'): ?>
                        <form method="post" class="mt-auto">
                            <input type="hidden" name="dish_id" value="<?= $dish['id'] ?>">
                            <?php if ($user['role_name'] === 'Waiter'): ?>
                                <div class="mb-2">
                                    <label class="form-label">Cliente</label>
                                    <select name="client_id" class="form-select" required>
                                        <option value="">Seleccione cliente</option>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['username']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                            <div class="mb-2">
                                <label class="form-label">Cantidad</label>
                                <input type="number" class="form-control quantity-input" name="quantity" value="1" min="1" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Pedir</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-secondary">Los chefs no pueden crear pedidos desde aquí.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
