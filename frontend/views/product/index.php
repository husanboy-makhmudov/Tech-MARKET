<?php
use yii\widgets\ListView;
use yii\helpers\Html;

/** @var $category common\models\Category */
/** @var $dataProvider yii\data\ActiveDataProvider */

$this->title = $category->name;
?>

<h2 class="mb-4"><?= Html::encode($category->name) ?></h2>

<?php if ($dataProvider->getTotalCount() === 0): ?>
    <div class="alert alert-info">
        Bu kategoriyada mahsulot yo‘q
    </div>
<?php endif; ?>

<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemOptions' => ['class' => 'col-md-3 mb-4'],
    'layout' => "<div class='row'>{items}</div>\n{pager}",
    'itemView' => function ($model) {
        return $this->render('_card', [
            'model' => $model,
        ]);
    },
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
