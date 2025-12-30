<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $id integer */

$this->title = 'Buyurtma muvaffaqiyatli';
?>

<div class="alert alert-success mt-4">
    <h3>✅ Buyurtmangiz qabul qilindi!</h3>

    <p>
        Buyurtma raqami:
        <strong>#<?= Html::encode($id) ?></strong>
    </p>

    <p>
        Tez orada operatorlarimiz siz bilan bog‘lanadi.
    </p>

    <a href="<?= Url::to(['/site/index']) ?>" class="btn btn-primary mt-3">
        🏠 Bosh sahifaga qaytish
    </a>
</div>
