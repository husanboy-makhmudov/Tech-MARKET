<?php

use common\models\Product;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var common\models\ProductSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Products';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Product', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => [
            'class' => yii\widgets\LinkPager::class,
            'options' => ['class' => 'pagination justify-content-center'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => 'page-link'],
            'activePageCssClass' => 'active',
        ],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'label' => 'Image',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->image) {
                        return Html::img(
                            Yii::getAlias('@web') . '/uploads/' . $model->image,
                            ['width' => 60, 'style' => 'border-radius:6px']
                        );
                    }
                    return '<span class="text-muted">No image</span>';
                }
            ],
            [
                'attribute' => 'category_id',
                'label' => 'Category',
                'value' => function ($model) {
                    return $model->category->name ?? '-';
                },
            ],
            'name',
            'price',
            'old_price',
            [
                'attribute' => 'status',
                'label' => 'Status',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->status == Product::STATUS_ACTIVE) {
                        return '<span class="badge bg-success">Active</span>';
                    }
                    return '<span class="badge bg-danger">Inactive</span>';
                }
            ],
            [
                'attribute' => 'is_homepage',
                'label' => 'Homepage',
                'format' => 'raw',
                'filter' => [
                    Product::HOMEPAGE_YES => 'Yes',
                    Product::HOMEPAGE_NO => 'No',
                ],
                'contentOptions' => ['class' => 'text-center'],
                'headerOptions' => ['class' => 'text-center'],
                'value' => function (Product $model) {
                    if ($model->is_homepage) {
                        return '<span class="badge bg-success">✔ Home</span>';
                    }
                    return '<span class="badge bg-primary text-light">✖ No</span>';
                },
            ],

            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'urlCreator' => function ($action, Product $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
