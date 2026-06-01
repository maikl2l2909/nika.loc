<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Purchase;

/* @var $this yii\web\View */
/* @var $model common\models\Purchase */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="purchase-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($model); ?>

    <?php echo $form->field($model, 'datePurchase')->widget(\kartik\date\DatePicker::class, [
            'type' => \kartik\date\DatePicker::TYPE_INPUT,
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true,
            ],
        ]) ?>

    <?php echo $form->field($model, 'status')->dropDownList(Purchase::getStatusList(), ['prompt' => '-']) ?>

<!--    --><?php //echo $form->field($model, 'updated_at')->textInput() ?>

<!--    --><?php //echo $form->field($model, 'created_by')->textInput() ?>

<!--    --><?php //echo $form->field($model, 'updated_by')->textInput() ?>

    <div class="form-group">
        <?php echo Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
