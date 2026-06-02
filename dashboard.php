<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
$user = currentUser();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Bienvenido, <?= htmlspecialchars($user['username']) ?></h4>
                <p class="card-text">Rol asignado: <strong><?= htmlspecialchars($user['role_name']) ?></strong>.</p>
                <p class="card-text">Use el menú para ver el menú, gestionar pedidos o acceder a las funciones según su rol.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="list-group shadow-sm">
            <a href="menu.php" class="list-group-item list-group-item-action">Ver Menú</a>
            <a href="orders.php" class="list-group-item list-group-item-action">Mis Pedidos</a>
            <?php if ($user['role_name'] === 'Administrator'): ?>
                <a href="admin.php" class="list-group-item list-group-item-action">Panel Administrativo</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row mt-4">
    <?php if ($user['role_name'] === 'Administrator'): ?>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Administrador</h5>
                    <p class="card-text">Gestiona usuarios, platos y órdenes desde el panel administrativo.</p>
                    <a href="admin.php" class="btn btn-primary">Ir al panel</a>
                </div>
            </div>
        </div>
    <?php elseif ($user['role_name'] === 'Chef'): ?>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Chef</h5>
                    <p class="card-text">Revisa órdenes y actualiza estados de preparación.</p>
                    <a href="orders.php" class="btn btn-primary">Ver pedidos</a>
                </div>
            </div>
        </div>
    <?php elseif ($user['role_name'] === 'Waiter'): ?>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Camarero</h5>
                    <p class="card-text">Realiza pedidos para clientes y marca pedidos como entregados.</p>
                    <a href="menu.php" class="btn btn-primary">Tomar pedido</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Cliente</h5>
                    <p class="card-text">Explora el menú y realiza pedidos en línea.</p>
                    <a href="menu.php" class="btn btn-primary">Ver menú</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php';
