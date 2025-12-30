<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;

/** @var yii\web\View $this */
/** @var common\models\Category $model */
/** @var yii\widgets\ActiveForm $form */

$query = Category::find()
    ->where(['status' => 1])
    ->andWhere(['parent_id' => null]);


if (!$model->isNewRecord) {
    $query->andWhere(['!=', 'id', $model->id]);
}

$parents = ArrayHelper::map(
    $query->all(),
    'id',
    'name'
);
?>

<div class="category-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'parent_id')->dropDownList(
        $parents,
        ['prompt' => 'Asosiy kategoriya']
    ) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList(
        [
            1 => 'Active',
            0 => 'Inactive',
        ],
        [
            'prompt' => 'Statusni tanlang'
        ]
    ) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
