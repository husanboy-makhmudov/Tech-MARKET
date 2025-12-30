<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;

/** @var yii\web\View $this */
/** @var common\models\Product $model */
/** @var yii\widgets\ActiveForm $form */

?>
<?php
$mainCategories = ArrayHelper::map(
    Category::find()
        ->where(['parent_id' => null, 'status' => 1])
        ->all(),
    'id',
    'name'
);
?>
<div class="product-form">

    <?php  $categories = ArrayHelper::map(
        Category::find()
            ->where(['status' => 1])
            ->all(),
        'id',
        'name'
    ); ?>

    <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
    ]); ?>

    <!-- ASOSIY CATEGORY -->
    <?= $form->field($model, 'parent_category')->dropDownList(
        $mainCategories,
        [
            'prompt' => 'Asosiy kategoriya tanlang',
            'id' => 'parent-category',
        ]
    ) ?>

    <!-- SUB CATEGORY -->
    <?= $form->field($model, 'category_id')->dropDownList(
        [],
        [
            'prompt' => 'Oldin asosiy kategoriyani tanlang',
            'id' => 'sub-category',
            'data-selected' => $model->category_id,
            'disabled' => true,
        ]
    ) ?>

    <div class="mb-3">
        <label class="form-label fw-bold">🖼 Mahsulot rasmi</label>

        <div class="d-flex align-items-center gap-3">

            <!-- PREVIEW -->
            <div>
                <img
                        id="image-preview"
                        src="<?= !$model->isNewRecord && $model->image
                            ? '/uploads/' . $model->image
                            : '' ?>"
                        style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #ddd;"
                >
            </div>

            <!-- BUTTON -->
            <div>
                <label class="btn btn-outline-primary mb-2">
                    <i class="bi bi-upload"></i> Rasm tanlash
                    <?= Html::activeFileInput($model, 'imageFile', [
                        'class' => 'd-none',
                        'id' => 'image-input'
                    ]) ?>
                </label>

                <div class="form-text">
                    JPG, JPEG, PNG, WEBP · max 2MB
                </div>
            </div>
        </div>
    </div>


    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'price')->textInput() ?>
    <?= $form->field($model, 'old_price')->textInput() ?>
    <?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Inactive']) ?>
    <div class="form-check form-switch mb-3 mt-3">
        <?= $form->field($model, 'is_homepage')->checkbox([
            'class' => 'form-check-input',
            'label' => '🏠 Home page’da chiqarish',
            'labelOptions' => ['class' => 'form-check-label'],
            'uncheck' => 0,
        ]) ?>
    </div>
    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>

    <?php ActiveForm::end(); ?>
</div>

<?php
$url = \yii\helpers\Url::to(['product/sub-categories']);

$this->registerJs(<<<JS
function loadSubCategories(parentId, selectedSub = null) {
    if (!parentId) {
        $('#sub-category')
            .html('<option>Avval asosiy kategoriya tanlang</option>')
            .prop('disabled', true);
        return;
    }

    $.get('{$url}', {parent_id: parentId}, function (data) {
        let options = '<option value="">Sub-kategoriya tanlang</option>';

        $.each(data, function (id, name) {
            let selected = selectedSub == id ? 'selected' : '';
            options += '<option value="' + id + '" ' + selected + '>' + name + '</option>';
        });

        $('#sub-category')
            .html(options)
            .prop('disabled', false);
    });
}

// 🔁 CHANGE EVENT
$('#parent-category').on('change', function () {
    loadSubCategories($(this).val());
});

// 🚀 UPDATE SAHIFA UCHUN AUTO LOAD
$(document).ready(function () {
    let parentId = $('#parent-category').val();
    let selectedSub = $('#sub-category').data('selected');

    if (parentId) {
        loadSubCategories(parentId, selectedSub);
    }
});
JS);
?>

<?php
$this->registerJs(<<<JS
$('#image-input').on('change', function () {
    const file = this.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        $('#image-preview').attr('src', e.target.result);
    };
    reader.readAsDataURL(file);
});
JS);
?>

