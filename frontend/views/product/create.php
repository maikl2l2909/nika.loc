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

    <h1>Мои заказы</h1>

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

    <?php if (Yii::$app->session->hasFlash('change-alert')) {
        echo \yii\bootstrap\Alert::widget([
            'body' => \yii\helpers\ArrayHelper::getValue(Yii::$app->session->getFlash('change-alert'), 'body'),
            'options' => [
                'class' => 'alert-error',
            ],
        ]);
    } ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'showFooter' => true,
//        'rowOptions' => function($model) {
//            if ($model->status == 2) {
//                return ['class' => 'danger'];
//            }
//        },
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
            [
                'format' => 'raw',
                'attribute' => 'url',
                'value' => function (   $model) {
                    return Html::a(\yii\helpers\StringHelper::truncateWords($model->name, 4), $model->url);
                }
            ],
            'art',
            'min_qty',
            'qty',
            [
                'label' => 'Цена',
                'attribute' => 'result_cost',
                'value' => function (Product $model) {
                    return Yii::$app->formatter->asDecimal($model->resultCost(), 2) . ' BYN';
                }
            ],
//            [
//                'label' => 'Цена',
//                'class' => NumberColumn::class,
//                'attribute' => 'result_cost',
//                'value' => function (Product $model) {
//                    return $model->result_cost;
//                }
//            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]);
    echo Product::$sum;
    ?>
</div>
