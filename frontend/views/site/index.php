<?php

use yii\helpers\Url;
use yii\helpers\Html;


?>

<h3 class="mb-3">📂 Kategoriyalar</h3>

<div class="row">
    <?php foreach ($categories as $category): ?>
        <div class="col-md-3 mb-3">
            <a href="<?= \yii\helpers\Url::to(['/category/view', 'id' => $category->id]) ?>"
               class="card text-decoration-none">
                <div class="card-body text-center">
                    <strong><?= $category->name ?></strong>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>



<h3 class="mb-3">🔥 Tavsiya etilgan mahsulotlar</h3>

<div class="row">
    <?php foreach ($products as $product): ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card h-100 shadow-sm">

                <?php if (!Yii::$app->user->isGuest): ?>
                    <button
                            class="favorite-icon-btn position-absolute top-0 end-0 m-2 btn btn-sm
            <?= $product->isFavorite() ? 'btn-danger' : 'btn-outline-danger' ?>"
                            data-id="<?= $product->id ?>"
                            data-action="<?= $product->isFavorite() ? 'remove' : 'add' ?>"
                            style="border-radius:50%; z-index:10;"
                    >
                        <?= $product->isFavorite() ? '❤️' : '🤍' ?>
                    </button>
                <?php endif; ?>

                <div class="ratio ratio-4x3">
                    <img
                            src="<?= Yii::getAlias('@web') ?>/uploads/<?= Html::encode($product->image ?? 'no-image.png') ?>"
                            class="card-img-top img-fluid"
                            alt="<?= Html::encode($product->name) ?>"
                            style="object-fit: contain; padding: 10px;"
                    >
                </div>

                <div class="card-body">
                    <h6 class="mb-1"><?= $product->name ?></h6>

                    <?php if ($product->old_price): ?>
                        <del class="text-muted">
                            <?= number_format($product->old_price, 0, '', ' ') ?> so'm
                        </del>
                    <?php endif; ?>

                    <div class="fw-bold text-primary">
                        <?= number_format($product->price, 0, '', ' ') ?> so'm
                    </div>
                </div>

                <div class="card-footer bg-white border-0">
                    <a href="<?= Url::to(['/product/view', 'id' => $product->id]) ?>"
                       class="btn btn-outline-primary btn-sm w-100">
                        Ko‘rish
                    </a>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>
