<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Регистрация';
?>
<div class="site-register">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title"><?= Html::encode($this->title) ?></h1>
                </div>
                <div class="card-body">
                    <p>Пожалуйста, заполните следующие поля для регистрации:</p>

                    <?php $form = ActiveForm::begin(['id' => 'register-form']); ?>

                        <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                        <?= $form->field($model, 'email')->input('email') ?>

                        <?= $form->field($model, 'password_hash')->passwordInput()->label('Пароль') ?>

                        <div class="form-group">
                            <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-success btn-block', 'name' => 'register-button']) ?>
                        </div>

                    <?php ActiveForm::end(); ?>
                    
                    <div class="text-center">
                        <p>Уже есть аккаунт? <a href="<?= \yii\helpers\Url::to(['site/login']) ?>">Войти</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
