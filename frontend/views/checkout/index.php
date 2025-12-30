<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
?>

<h2>📦 Buyurtmani rasmiylashtirish</h2>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($order, 'fullname') ?>
<?= $form->field($order, 'phone') ?>
<?= $form->field($order, 'address')->textarea() ?>

<button class="btn btn-success btn-lg mt-3">
    Buyurtma berish
</button>

<?php ActiveForm::end(); ?>
