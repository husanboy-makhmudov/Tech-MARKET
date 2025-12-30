<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $category common\models\Category */
/** @var $children common\models\Category[] */

$this->title = $category->name;
?>

<h2 class="mb-4"><?= Html::encode($category->name) ?></h2>

<?php if (empty($children)): ?>
    <div class="alert alert-info">
        Bu kategoriyada sub-category yo‘q
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($children as $child): ?>
            <div class="col-md-3 mb-4">
                <a href="<?= Url::to(['/product/index', 'id' => $child->id]) ?>"
                   class="card text-decoration-none h-100">
                    <div class="card-body text-center">
                        <strong><?= Html::encode($child->name) ?></strong>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
