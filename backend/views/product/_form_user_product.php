<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Product */
/* @var $form yii\bootstrap\ActiveForm */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php echo $form->errorSummary($modelForSave); ?>

    <?php echo $form->field($modelForSave, 'url')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($modelForSave, 'qty')->textInput() ?>

    <div class="form-group">
        <?php echo Html::submitButton($modelForSave->isNewRecord ? 'Добавить товар' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
