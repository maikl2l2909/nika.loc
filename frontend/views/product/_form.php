<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Product */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="product-form">

    <?php $form = ActiveForm::begin([
        'enableAjaxValidation' => false,
        'enableClientValidation' => false,
    ]); ?>

<!--    --><?//= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'url', [ 'options' => ['class' => 'col-md-11']])->textInput(['maxlength' => true])->label('Ссылка') ?>

    <?= $form->field($model, 'qty', [ 'options' => ['class' => 'col-md-1']])->textInput(['maxlength' => true, 'value' => $model->qty ? $model->qty : 1])->label('Количество') ?>

<!--    --><?//= $form->field($model, 'art')->textInput(['maxlength' => true]) ?>

<!--    --><?//= $form->field($model, 'price')->textInput() ?>

<!--    --><?//= $form->field($model, 'delivery_cost')->textInput() ?>

<!--    --><?//= $form->field($model, 'photo_path')->textInput(['maxlength' => true]) ?>

<!--    --><?//= $form->field($model, 'status')->textInput() ?>

<!--    --><?//= $form->field($model, 'created_at')->textInput() ?>

<!--    --><?//= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Добавить товар', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
