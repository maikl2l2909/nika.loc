<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use common\models\Product;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Добавить товар
        ', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => '\kartik\grid\SerialColumn'],

            'art',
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
                'attribute' => 'name',
                'value' => function (Product $model) {
                    return Html::a($model->name, $model->url);
                }
            ],
            'min_qty',
            'qty',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function($model) {
                    return Product::statuses()[$model->status];
                },
            ],
            [
                'attribute' => 'price',
                'class' => '\kartik\grid\FormulaColumn',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDecimal($model->resultCost(), 2) . ' BYN';
                },
                'pageSummary' => function () use ($sumPriceProduct) {
                    return Yii::$app->formatter->asDecimal($sumPriceProduct, 2) . ' BYN';
                }
            ],

            ['class' => '\kartik\grid\ActionColumn'],
        ],
        'showPageSummary' => true,
    ]); ?>
</div>
