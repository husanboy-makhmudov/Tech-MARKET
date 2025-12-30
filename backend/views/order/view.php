<?php
use yii\helpers\Html;
use common\models\Order;

/** @var $order common\models\Order */

$this->title = 'Buyurtma #' . $order->id;
?>

<h2>🧾 Buyurtma #<?= $order->id ?></h2>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Ism:</strong> <?= Html::encode($order->fullname) ?></p>
        <p><strong>Telefon:</strong> <?= Html::encode($order->phone) ?></p>
        <p><strong>Manzil:</strong> <?= Html::encode($order->address) ?></p>

        <p>
            <strong>Status:</strong>
            <?php
            echo match ($order->status) {
                Order::STATUS_NEW =>
                Html::tag('span', 'Yangi', ['class' => 'badge bg-warning text-dark']),
                Order::STATUS_PAID =>
                Html::tag('span', 'To‘langan', ['class' => 'badge bg-primary ']),
                Order::STATUS_CANCELLED =>
                Html::tag('span', 'Bekor qilingan', ['class' => 'badge bg-danger']),
                Order::STATUS_DELIVERED =>
                Html::tag('span', 'Yetkazilgan', ['class' => 'badge bg-success']),
                default =>
                Html::tag('span', 'Noma’lum', ['class' => 'badge bg-secondary']),
            };
            ?>
        </p>

        <p>
            <strong>Jami:</strong>
            <span class="fs-5 fw-bold"><?= $order->total_price ?> so‘m</span>
        </p>

        <div class="d-flex gap-2 mt-3">

            <?= Html::a(
                '⬅️ Orqaga',
                ['index'],
                ['class' => 'btn btn-secondary']
            ) ?>
        </div>
    </div>
</div>

<hr>

<h4>📦 Buyurtmadagi mahsulotlar</h4>

<table class="table table-bordered table-striped">
    <thead>
    <tr>
        <th>#</th>
        <th>Rasm</th>
        <th>Mahsulot</th>
        <th>Narx</th>
        <th>Soni</th>
        <th>Jami</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($order->items as $i => $item): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td style="width:80px">
                <?php if ($item->product && $item->product->image): ?>
                    <img
                            src="<?= Yii::getAlias('@web') ?>/uploads/<?= Html::encode($item->product->image) ?>"
                            alt="<?= Html::encode($item->product->name) ?>"
                            style="width:60px; height:60px; object-fit:cover; border-radius:6px;"
                    >
                <?php else: ?>
                    <span class="text-muted">—</span>
                <?php endif; ?>
            </td>
            <td><?= Html::encode($item->product->name ?? '-') ?></td>
            <td><?= $item->price ?> so‘m</td>
            <td><?= $item->qty ?></td>
            <td>
                <strong><?= $item->price * $item->qty ?> so‘m</strong>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
