<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\User $user */
/** @var app\models\Product[] $products */
/** @var app\models\Order[] $orders */
/** @var app\models\User[] $users */

$this->title = 'Панель управления';
?>
<div class="site-dashboard">
    <div class="row">
        <div class="col-12">
            <h1><?= Html::encode($this->title) ?></h1>
            <p>Добро пожаловать, <?= Html::encode($user->username) ?>! 
               Ваша роль: <strong><?= Html::encode($user->role->name) ?></strong></p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Товары</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Просмотр списка товаров</p>
                    <p class="card-text"><strong>Всего товаров:</strong> <?= count($products) ?></p>
                    <a href="#products" class="btn btn-primary" onclick="showProducts()">Показать товары</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Заказы</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Просмотр списка заказов</p>
                    <p class="card-text"><strong>Всего заказов:</strong> <?= count($orders) ?></p>
                    <a href="#orders" class="btn btn-primary" onclick="showOrders()">Показать заказы</a>
                </div>
            </div>
        </div>

        <?php if ($user->isAdmin()): ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Пользователи</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">Управление пользователями</p>
                    <p class="card-text"><strong>Всего пользователей:</strong> <?= count($users) ?></p>
                    <a href="#users" class="btn btn-primary" onclick="showUsers()">Показать пользователей</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Админские функции -->
    <?php if ($user->isAdmin()): ?>
    <div class="row">
        <div class="col-12">
            <h2>Административные функции</h2>
            <div class="btn-group" role="group">
                <a href="<?= Url::to(['admin/users']) ?>" class="btn btn-outline-primary">Управление пользователями</a>
                <a href="<?= Url::to(['admin/products']) ?>" class="btn btn-outline-primary">Управление товарами</a>
                <a href="<?= Url::to(['admin/orders']) ?>" class="btn btn-outline-primary">Управление заказами</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Секция товаров -->
    <div id="products-section" class="row mt-4" style="display: none;">
        <div class="col-12">
            <h3>Товары</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Цена</th>
                            <th>Категория</th>
                            <th>Дата создания</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product->id ?></td>
                            <td><?= Html::encode($product->name) ?></td>
                            <td><?= Html::encode($product->description) ?></td>
                            <td><?= number_format($product->price, 2) ?> ₽</td>
                            <td><?= Html::encode($product->category) ?></td>
                            <td><?= Yii::$app->formatter->asDate($product->created_at) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Секция заказов -->
    <div id="orders-section" class="row mt-4" style="display: none;">
        <div class="col-12">
            <h3>Заказы</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Товар</th>
                            <th>Количество</th>
                            <th>Общая стоимость</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?= $order->id ?></td>
                            <td><?= Html::encode($order->user->username) ?></td>
                            <td><?= Html::encode($order->product->name) ?></td>
                            <td><?= $order->quantity ?></td>
                            <td><?= number_format($order->total_price, 2) ?> ₽</td>
                            <td>
                                <span class="badge badge-<?= $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') ?>">
                                    <?= Html::encode($order->status) ?>
                                </span>
                            </td>
                            <td><?= Yii::$app->formatter->asDate($order->created_at) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Секция пользователей (только для админов) -->
    <?php if ($user->isAdmin()): ?>
    <div id="users-section" class="row mt-4" style="display: none;">
        <div class="col-12">
            <h3>Пользователи</h3>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя пользователя</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Дата создания</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= $u->id ?></td>
                            <td><?= Html::encode($u->username) ?></td>
                            <td><?= Html::encode($u->email) ?></td>
                            <td>
                                <span class="badge badge-<?= $u->isAdmin() ? 'danger' : 'secondary' ?>">
                                    <?= Html::encode($u->role->name) ?>
                                </span>
                            </td>
                            <td><?= Yii::$app->formatter->asDate($u->created_at) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function showProducts() {
    document.getElementById('products-section').style.display = 'block';
    document.getElementById('orders-section').style.display = 'none';
    <?php if ($user->isAdmin()): ?>
    document.getElementById('users-section').style.display = 'none';
    <?php endif; ?>
}

function showOrders() {
    document.getElementById('products-section').style.display = 'none';
    document.getElementById('orders-section').style.display = 'block';
    <?php if ($user->isAdmin()): ?>
    document.getElementById('users-section').style.display = 'none';
    <?php endif; ?>
}

<?php if ($user->isAdmin()): ?>
function showUsers() {
    document.getElementById('products-section').style.display = 'none';
    document.getElementById('orders-section').style.display = 'none';
    document.getElementById('users-section').style.display = 'block';
}
<?php endif; ?>
</script>
