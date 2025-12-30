<?php
use yii\grid\GridView;
use yii\helpers\Html;
use common\models\Order;

/** @var $searchModel backend\models\OrderSearch */
/** @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Buyurtmalar';
?>

<h1>📦 Buyurtmalar</h1>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel'  => $searchModel,
    'tableOptions' => ['class' => 'table table-bordered table-hover'],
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
            'attribute' => 'fullname',
            'filterInputOptions' => [
                'class' => 'form-control',
                'placeholder' => 'Ism bo‘yicha qidirish',
            ],
        ],

        [
            'attribute' => 'phone',
            'filterInputOptions' => [
                'class' => 'form-control',
                'placeholder' => 'Telefon',
            ],
        ],

        [
            'attribute' => 'total_price',
            'format' => 'raw',
            'filter' => false,
            'value' => fn($model) =>
            Html::tag('strong', $model->total_price . ' so‘m'),
        ],

        [
            'attribute' => 'status',
            'format' => 'raw',
            'filter' => Html::activeDropDownList(
                $searchModel,
                'status',
                [
                    Order::STATUS_NEW => 'Yangi',
                    Order::STATUS_PAID => 'To‘langan',
                    Order::STATUS_CANCELLED => 'Bekor qilingan',
                    Order::STATUS_DELIVERED  => 'Yetkazildi'
                ],
                [
                    'class' => 'form-select',
                    'prompt' => 'Tanlang',
                ]
            ),
            'value' => function (Order $model) {
                return match ($model->status) {
                    Order::STATUS_NEW =>
                    Html::tag('span', 'Yangi', ['class' => 'badge bg-warning text-dark']),
                    Order::STATUS_PAID =>
                    Html::tag('span', 'To‘langan', ['class' => 'badge bg-primary']),
                    Order::STATUS_CANCELLED =>
                    Html::tag('span', 'Bekor qilingan', ['class' => 'badge bg-danger']),
                    Order::STATUS_DELIVERED =>
                    Html::tag('span', 'Yetkazildi', ['class' => 'badge bg-success']),
                    default =>
                    Html::tag('span', 'Noma’lum', ['class' => 'badge bg-secondary']),
                };
            },
        ],


        [
            'attribute' => 'created_at',
            'format' => 'date',
            'filter' => false,
        ],

        [
            'label' => 'Amallar',
            'format' => 'raw',
            'value' => function (Order $model) {
                return
                    Html::a('<i class="bi bi-eye"></i>', ['view', 'id' => $model->id], [
                        'class' => 'btn btn-sm btn-outline-primary',
                        'title' => 'Ko‘rish',
                    ]) . ' ' .

                    Html::a('💰', [
                        'change-status',
                        'id' => $model->id,
                        'status' => Order::STATUS_PAID
                    ], [
                        'class' => 'btn btn-sm btn-success',
                        'title' => 'To‘langan',
                        'data-confirm' => 'Statusni "To‘langan" ga o‘zgartirasizmi?',
                    ]) . ' ' .

                    Html::a('🚚', [
                        'change-status',
                        'id' => $model->id,
                        'status' => Order::STATUS_DELIVERED
                    ], [
                        'class' => 'btn btn-sm btn-primary',
                        'title' => 'Yetkazildi',
                        'data-confirm' => 'Buyurtma yetkazildi deb belgilansinmi?',
                    ]) . ' ' .

                    Html::a('❌', [
                        'change-status',
                        'id' => $model->id,
                        'status' => Order::STATUS_CANCELLED
                    ], [
                        'class' => 'btn btn-sm btn-danger',
                        'title' => 'Bekor qilish',
                        'data-confirm' => 'Buyurtmani bekor qilasizmi?',
                    ]);
            },
        ],

    ],
]); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

