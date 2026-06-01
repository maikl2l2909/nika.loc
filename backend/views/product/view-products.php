<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Product;
use common\grid\EnumColumn;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a('Create Product', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'art',
            [
                'attribute' => 'username',
                'label' => 'Пользователь',
                'value' => function(Product $model) {
                    return Html::a($model->user->username, ['product/user-product', 'userId' => $model->user_id]);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'contentOptions' => ['class' => 'status'],
                'value' => function($model) {
                    return Html::dropDownList('status', $model->status, Product::statuses(), [
                        'data-id' => $model->id
                    ]);
                },
                'filter' => Product::statuses(),
            ],
            [
                'format' => 'raw',
                'attribute' => 'name',
                'value' => function (Product $model) {
                    return Html::a($model->name, $model->url);
                }
            ],
            'price',
            'total_price',
            'qty',
            'min_qty',
            'delivery_cost',
            'result_cost',
            'created_at:datetime',

            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'product',
                'template' => '{update-status}<br>{view}<br>{update}<br>{delete}',
                'buttons' => [
                    'update-status' => function ($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-chevron-down" style="font-size: 18px;"></span>', $url, ['title' => 'Статус заказан']);
                    },
                ],
            ],
//            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
