<?php
use yii\helpers\Html;

/** @var $this yii\web\View */
/** @var $product common\models\Product */

$this->title = $product->name;
?>

<div class="row">
    <!-- RASM -->
    <div class="col-md-5">
        <img
            src="<?= Yii::getAlias('@web') ?>/uploads/<?= Html::encode($product->image ?? 'no-image.png') ?>"
            class="img-fluid rounded"
            alt="<?= Html::encode($product->name) ?>"
        >

    </div>

    <!-- MA'LUMOT -->
    <div class="col-md-7">
        <h2><?= Html::encode($product->name) ?></h2>

        <?php if ($product->old_price): ?>
            <del class="text-muted fs-5">
                <?= number_format($product->old_price, 0, '', ' ') ?> so'm
            </del>
        <?php endif; ?>

        <div class="fs-3 fw-bold text-primary mb-3">
            <?= number_format($product->price, 0, '', ' ') ?> so'm
        </div>

        <div class="mb-4">
            <?= nl2br(Html::encode($product->description)) ?>
        </div>

        <button
                type="button"
                class="btn btn-primary add-to-cart-btn"
                data-id="<?= $product->id ?>"
        >
            🛒 Korzinkaga qo‘shish
        </button>
    </div>
</div>

<?php if (!Yii::$app->user->isGuest): ?>
    <div id="favorite-box">
        <button
                class="btn <?= $product->isFavorite() ? 'btn-danger' : 'btn-outline-danger' ?> favorite-btn"
                data-id="<?= $product->id ?>"
                data-action="<?= $product->isFavorite() ? 'remove' : 'add' ?>"
        >
            <?= $product->isFavorite()
                ? '❤️ Olib tashlash'
                : '🤍 Sevimlilarga qo‘shish'
            ?>
        </button>
    </div>
<?php endif; ?>

