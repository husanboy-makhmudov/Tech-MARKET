<?php
use yii\helpers\Html;

/** @var $order common\models\Order */

$this->title = 'Buyurtma #' . $order->id;
?>

<h2>🧾 Buyurtma #<?= $order->id ?></h2>

<p><strong>Status:</strong> <?= $order->getStatusLabel() ?></p>
<p><strong>Jami:</strong> <?= $order->total_price ?> so‘m</p>
<p><strong>Sana:</strong> <?= Yii::$app->formatter->asDate($order->created_at) ?></p>

<hr>

<h4>Mahsulotlar</h4>

<table class="table table-bordered">
    <tr>
        <th>Product</th>
        <th>Narx</th>
        <th>Soni</th>
        <th>Jami</th>
    </tr>

    <?php foreach ($order->items as $item): ?>
        <tr>
            <td><?= $item->product->name ?></td>
            <td><?= $item->price ?></td>
            <td><?= $item->qty ?></td>
            <td><?= $item->price * $item->qty ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<p>
    <?= Html::a('⬅️ Orqaga', ['/cabinet/orders'], ['class' => 'btn btn-secondary']) ?>
</p>
