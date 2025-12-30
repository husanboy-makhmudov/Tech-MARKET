<?php
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Mening buyurtmalarim';
?>

<h2>📦 Mening buyurtmalarim</h2>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        [
            'label' => 'Image',
            'format' => 'raw',
            'value' => function ($model) {
                if ($model->item->product->image) {
                    return Html::img(
                        Yii::getAlias('@web') . '/uploads/' . $model->item->product->image,
                        ['width' => 60, 'style' => 'border-radius:6px']
                    );
                }
                return '<span class="text-muted">No image</span>';
            }
        ],
        'total_price',
        [
            'attribute' => 'status',
            'value' => fn($model) => $model->getStatusLabel(),
        ],
        'created_at:date',
        [
            'label' => 'Ko‘rish',
            'format' => 'raw',
            'value' => fn($model) =>
            Html::a('Batafsil', ['/cabinet/order-view', 'id' => $model->id],
                ['class' => 'btn btn-sm btn-primary']),
        ],
    ],
]) ?>
