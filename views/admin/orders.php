<?php

use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\OrderSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Заказы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="order-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Создать заказ', ['create-order'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'user_id',
                'value' => function ($model) {
                    return $model->user->username;
                },
            ],
            [
                'attribute' => 'product_id',
                'value' => function ($model) {
                    return $model->product->name;
                },
            ],
            'quantity',
            [
                'attribute' => 'total_price',
                'value' => function ($model) {
                    return number_format($model->total_price, 2) . ' ₽';
                },
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    $badgeClass = $model->status === 'completed' ? 'success' : ($model->status === 'pending' ? 'warning' : 'info');
                    return '<span class="badge badge-' . $badgeClass . '">' . Html::encode($model->status) . '</span>';
                },
                'format' => 'raw',
            ],
            'created_at:datetime',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('Просмотр', ['view-order', 'id' => $model->id], ['class' => 'btn btn-sm btn-info']);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('Изменить', ['update-order', 'id' => $model->id], ['class' => 'btn btn-sm btn-warning']);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('Удалить', ['delete-order', 'id' => $model->id], [
                            'class' => 'btn btn-sm btn-danger',
                            'data' => [
                                'confirm' => 'Вы уверены, что хотите удалить этот заказ?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
