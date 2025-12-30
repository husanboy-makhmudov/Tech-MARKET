<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Sevimli mahsulotlar';
?>

<h2>❤️ Sevimlilar</h2>

<?php if (empty($favorites)): ?>
    <div class="alert alert-info">Hozircha sevimli mahsulot yo‘q</div>
<?php else: ?>

    <div class="row" id="favorite-list">
        <?php foreach ($favorites as $fav): ?>
            <?php $p = $fav->product; ?>

            <div
                    class="col-md-3 mb-4"
                    id="favorite-card-<?= $p->id ?>"
            >
                <div class="card h-100">
                    <div class="ratio ratio-4x3">
                        <img
                                src="<?= Yii::getAlias('@web') ?>/uploads/<?= Html::encode($p->image ?? 'no-image.png') ?>"
                                class="card-img-top img-fluid"
                                alt="<?= Html::encode($p->name) ?>"
                                style="object-fit: contain; padding: 10px;"
                        >
                    </div>

                    <div class="card-body">
                        <h6><?= Html::encode($p->name) ?></h6>
                        <div class="fw-bold"><?= $p->price ?> so‘m</div>
                    </div>

                    <div class="card-footer d-flex gap-1">
                        <a
                                href="<?= Url::to(['/product/view','id'=>$p->id]) ?>"
                                class="btn btn-sm btn-primary"
                        >
                            Ko‘rish
                        </a>

                        <!-- ❌ AJAX REMOVE -->
                        <button
                                class="btn btn-sm btn-danger remove-favorite-btn"
                                data-id="<?= $p->id ?>"
                        >
                            ❌
                        </button>
                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    </div>

<?php endif; ?>
