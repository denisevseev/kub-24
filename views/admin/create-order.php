<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Order $model */

$this->title = 'Создать заказ';
$this->params['breadcrumbs'][] = ['label' => 'Заказы', 'url' => ['orders']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="order-form">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'user_id')->dropDownList(
            \yii\helpers\ArrayHelper::map(\app\models\User::find()->all(), 'id', 'username'),
            ['prompt' => 'Выберите пользователя']
        ) ?>

        <?= $form->field($model, 'product_id')->dropDownList(
            \yii\helpers\ArrayHelper::map(\app\models\Product::find()->all(), 'id', 'name'),
            ['prompt' => 'Выберите товар']
        ) ?>

        <?= $form->field($model, 'quantity')->textInput(['type' => 'number']) ?>

        <?= $form->field($model, 'total_price')->textInput(['type' => 'number', 'step' => '0.01']) ?>

        <?= $form->field($model, 'status')->dropDownList([
            'pending' => 'Ожидает',
            'processing' => 'В обработке',
            'shipped' => 'Отправлен',
            'completed' => 'Завершен',
            'cancelled' => 'Отменен',
        ], ['prompt' => 'Выберите статус']) ?>

        <div class="form-group">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
