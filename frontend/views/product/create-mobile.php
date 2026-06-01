<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Product;
use common\components\custom\NumberColumn;

/* @var $this yii\web\View */
/* @var $model common\models\Product */

$this->title = 'Create Product';
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;


$this->registerJsFile('/js/ajax.js', [
    'depends' => \frontend\assets\FrontendAsset::class,
]);
?>
<div class="product-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

    <?php
    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => $productClient,
        'pagination' => [
            'pageSize' => 20,
        ],
    ]);
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'showFooter' => true,
        'rowOptions' => function($model) {
            if ($model->status == 2) {
                return ['class' => 'danger'];
            }
        },
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'label' => 'Изображение',
                'format' => 'raw',
                'footer' => '<b>Итог</b>',
                'contentOptions' => ['class' => 'image'],
                'value' => function(Product $model) {
                    return Html::img($model->photo_path);
                }
            ],
            'url:url',
            [
                'label' => 'Имя',
                'format' => 'raw',
                'value' => 'name'
            ],
            'art',
            'min_qty',
            'qty',
            'price',
            'result_cost',
            [
                'label' => 'Цена',
                'value' => function(Product $model) {
                    if($model->qty >= $model->min_qty){
                        $resultPrice = ($model->price * $model->qty + $model->delivery_cost) * 1.07;
                        Product::$sum += $resultPrice;
                        return $resultPrice;
                    } else {
                        $resultPrice = ($model->price * $model->qty + ($model->delivery_cost / $model->min_qty) * $model->qty) * 1.07;
                        Product::$sum += $resultPrice;
                        return $resultPrice;
                    }
                }
            ],
            [
                'label' => 'Цена',
                'class' => NumberColumn::class,
                'attribute' => 'result_cost'
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]);
    echo Product::$sum;
    ?>
</div>
