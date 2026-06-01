<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Purchase;

/* @var $this yii\web\View */
/* @var $searchModel common\models\PurchaseSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchases';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-index">

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php echo Html::a('Создать закупку ', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'rowOptions' => function($model) {
            if ($model->status == Purchase::CLOSED_STATUS) {
                return ['class' => 'danger'];
            } else {
                return ['class' => 'success'];
            }
        },
        'columns' => [

            [
                'attribute' => 'id',
                'label' => 'Номер закупки',
            ],
            [
                'attribute' => 'datePurchase',
                'value' => function (Purchase $model) {
                    return Html::a($model->datePurchase, ['product/view-products', 'purchase' => $model->id]);
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'status',
                'value' => function(Purchase $model) {
                    return $model::getStatusList()[$model->status];
                }
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
