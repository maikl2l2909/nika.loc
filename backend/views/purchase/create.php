<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model common\models\Purchase */

$this->title = 'Create Purchase';
$this->params['breadcrumbs'][] = ['label' => 'Purchases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="purchase-create">

    <?php if (Yii::$app->session->hasFlash('change-alert')) {
        echo \yii\bootstrap\Alert::widget([
            'body' => \yii\helpers\ArrayHelper::getValue(Yii::$app->session->getFlash('change-alert'), 'body'),
            'options' => [
                'class' => 'alert-error',
            ],
        ]);
    } ?>

    <?php echo $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
