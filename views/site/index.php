<?php

/** @var yii\web\View $this */

$this->title = 'Система управления';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Добро пожаловать!</h1>

        <p class="lead">Система управления с авторизацией и ролями пользователей</p>

        <p>
            <a class="btn btn-lg btn-primary" href="<?= \yii\helpers\Url::to(['site/login']) ?>">Войти</a>
            <a class="btn btn-lg btn-success" href="<?= \yii\helpers\Url::to(['site/register']) ?>">Регистрация</a>
        </p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4 mb-3">
                <h2>Авторизация</h2>

                <p>Войдите в систему используя свои учетные данные. Система поддерживает роли пользователей: администратор и обычный пользователь.</p>

                <p><a class="btn btn-outline-secondary" href="<?= \yii\helpers\Url::to(['site/login']) ?>">Войти &raquo;</a></p>
            </div>
            <div class="col-lg-4 mb-3">
                <h2>Регистрация</h2>

                <p>Создайте новый аккаунт для доступа к системе. После регистрации вы сможете просматривать данные и управлять ими в зависимости от вашей роли.</p>

                <p><a class="btn btn-outline-secondary" href="<?= \yii\helpers\Url::to(['site/register']) ?>">Зарегистрироваться &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Функции</h2>

                <p>Система включает в себя управление пользователями, товарами и заказами. Администраторы имеют расширенные права доступа.</p>

                <p><a class="btn btn-outline-secondary" href="<?= \yii\helpers\Url::to(['site/about']) ?>">Подробнее &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
