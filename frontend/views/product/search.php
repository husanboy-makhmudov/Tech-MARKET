<?php
use yii\widgets\ListView;
use yii\helpers\Html;

/** @var $searchModel frontend\models\ProductSearch */
/** @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Qidiruv natijalari';
?>

<h2 class="mb-4">🔍 Qidiruv natijalari</h2>

<?php if ($dataProvider->getTotalCount() === 0): ?>
    <div class="alert alert-info">
        Hech qanday mahsulot topilmadi
    </div>
<?php endif; ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemOptions' => ['class' => 'col-md-3 mb-4'],
    'layout' => "<div class='row'>{items}</div>\n{pager}",
    'itemView' => '_card',
    'pager' => [
        'class' => \yii\widgets\LinkPager::class,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledListItemSubTagOptions' => [
            'tag' => 'span',
            'class' => 'page-link',
        ],
        'activePageCssClass' => 'active',
        'maxButtonCount' => 6,
        'prevPageLabel' => '‹',
        'nextPageLabel' => '›',
    ],
]) ?>
