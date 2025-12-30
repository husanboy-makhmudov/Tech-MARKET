<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $model common\models\Product */
?>

<div class="card h-100 position-relative">

    <!-- ❤️ FAVORITE ICON -->
    <?php if (!Yii::$app->user->isGuest): ?>
        <button
                class="favorite-icon-btn position-absolute top-0 end-0 m-2 btn btn-sm
            <?= $model->isFavorite() ? 'btn-danger' : 'btn-outline-danger' ?>"
                data-id="<?= $model->id ?>"
                data-action="<?= $model->isFavorite() ? 'remove' : 'add' ?>"
                style="border-radius:50%; z-index:10;"
        >
            <?= $model->isFavorite() ? '❤️' : '🤍' ?>
        </button>
    <?php endif; ?>

    <!-- 🖼 IMAGE -->
    <div class="ratio ratio-4x3">
        <img
                src="<?= Yii::getAlias('@web') ?>/uploads/<?= Html::encode($model->image ?? 'no-image.png') ?>"
                class="card-img-top img-fluid"
                alt="<?= Html::encode($model->name) ?>"
                style="object-fit: contain; padding: 10px;"
        >
    </div>

    <!-- 📦 BODY -->
    <div class="card-body">
        <h6><?= Html::encode($model->name) ?></h6>

        <?php if ($model->old_price): ?>
            <del class="text-muted"><?= number_format($model->old_price, 0, '', ' ') ?> so'm</del>
        <?php endif; ?>

        <div class="fw-bold text-primary">
            <?= number_format($model->price, 0, '', ' ') ?> so'm
        </div>
    </div>

    <!-- 🔗 FOOTER -->
    <div class="card-footer bg-white">
        <a href="<?= Url::to(['/product/view', 'id' => $model->id]) ?>"
           class="btn btn-sm btn-outline-primary w-100">
            Ko‘rish
        </a>
    </div>

</div>
