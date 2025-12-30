<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Product $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="product-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Category',
                'value' => $model->category->name ?? '-',
            ],
            'name',
            'price',
            'old_price',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => $model->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>',
            ],
            [
                'label' => 'Homepage',
                'format' => 'raw',
                'value' => $model->is_homepage
                    ? '<span class="badge bg-primary">🏠 Home page’da chiqadi</span>'
                    : '<span class="badge bg-secondary">—</span>',
            ],
            'description:ntext',
            [
                'attribute' => 'created_at',
                'value' => Yii::$app->formatter->asDate($model->created_at),
            ],
            [
                'attribute' => 'updated_at',
                'value' => Yii::$app->formatter->asDate($model->updated_at),
            ],
        ],
    ]) ?>


</div>
