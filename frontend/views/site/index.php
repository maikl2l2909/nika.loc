<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Product;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <h1>Товары других пользователей</h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>



    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'label' => 'Изображение',
                'format' => 'raw',
                'footer' => '<b>Итог</b>',
                'contentOptions' => ['class' => 'image'],
                'value' => function($model) {
                    return Html::img($model->photo_path);
                }
            ],
            [
                'format' => 'raw',
                'attribute' => 'url',
                'value' => function (   $model) {
                    return Html::a(\yii\helpers\StringHelper::truncateWords($model->name, 4), $model->url);
                }
            ],
//            [
//                'attribute' => 'price',
//                'value' => function ($model) {
//                    return $model->price . ' RUB';
//                }
//            ],
            [
                'label' => 'Цена',
                'attribute' => 'price',
                'value' => function (Product $model) {
                    return Yii::$app->formatter->asDecimal(($model->price + $model->delivery_cost) * Product::$rate, 2) . ' BYN';
                }
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'product',
                'template' => '{copy}',
                'buttons' => [
                    'copy' => function ($url) {
                        return Html::a('<span class="glyphicon glyphicon-copy" style="font-size: 18px;"></span>', $url, ['title' => 'Добавить себе']);
                    }
                ]
            ],

        ],
    ]); ?>
</div>
