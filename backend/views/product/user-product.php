<?php

use common\grid\EnumColumn;
use common\models\User;
use trntv\yii\datetime\DateTimeWidget;
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\web\JsExpression;
use common\models\Product;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Users');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <?php  echo $this->render('_form_user_product', ['modelForSave' => $modelForSave]); ?>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'autoXlFormat' => true,
        'showFooter' => true,
        'toggleDataContainer' => ['class' => 'btn-group mr-2'],
        'export'=>[
            'showConfirmAlert' => false,
            'target' => GridView::TARGET_BLANK,
        ],
        'options' => [
            'class' => 'grid-view table-responsive'
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'art',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function($model) {
                    return $model->user->username;
                }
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
                'attribute' => 'url',
                'value' => function (   $model) {
                    return Html::a($model->name, $model->url);
                }
            ],
            'price',
            'total_price',
            'qty',
            'min_qty',
            'delivery_cost',
            [
                'attribute' => 'price',
                'value' => function ($model) {
                    return Yii::$app->formatter->asDecimal($model->resultCost(), 2) . ' BYN';
                },
                'pageSummary' => function () use ($sumPriceProduct) {
                    return Yii::$app->formatter->asDecimal($sumPriceProduct, 2) . ' BYN';
                }
            ],
            ['class' => 'yii\grid\ActionColumn'],
        ],
        'showPageSummary' => true,
        'panel' => [
            'type' => 'primary',
        ]
    ]); ?>

</div>
