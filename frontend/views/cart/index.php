<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Korzinka';
$total = 0;
?>

<?php if (Yii::$app->session->hasFlash('checkout-warning')): ?>
    <div class="alert alert-warning">
        <?= Yii::$app->session->getFlash('checkout-warning') ?>
    </div>
<?php endif; ?>

<h2>🛒 Korzinka</h2>

<?php if (empty($cart)): ?>
    <div class="alert alert-info">Korzinka bo‘sh</div>
<?php else: ?>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Rasm</th>
            <th>Nomi</th>
            <th>Narx</th>
            <th>Soni</th>
            <th>Jami</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $item): ?>
            <?php $itemTotal = $item['price'] * $item['qty']; ?>
            <?php $total += $itemTotal; ?>
            <tr id="cart-row-<?= $item['id'] ?>"
                data-price="<?= $item['price'] ?>">
                <td width="80">
                    <?php if ($item['image']): ?>
                        <img src="/uploads/<?= Html::encode($item['image']) ?>" width="60">
                    <?php endif; ?>
                </td>
                <td><?= Html::encode($item['name']) ?></td>
                <td><?= Html::encode($item['price']) ?> so‘m</td>
                <td class="text-center">
                    <div class="d-flex justify-content-center align-items-center gap-2">
                        <button
                                class="btn btn-sm btn-outline-secondary qty-minus"
                                data-id="<?= $item['id'] ?>">−</button>

                        <strong id="qty-<?= $item['id'] ?>">
                            <?= $item['qty'] ?>
                        </strong>

                        <button
                                class="btn btn-sm btn-outline-secondary qty-plus"
                                data-id="<?= $item['id'] ?>">+</button>
                    </div>
                </td>
                <td>
    <span id="item-total-<?= $item['id'] ?>">
        <?= $itemTotal ?>
    </span> so‘m
                </td>
                <td>
                    <a
                            href="<?= Url::to(['/cart/remove', 'id' => $item['id']]) ?>"
                            class="btn btn-sm btn-danger"
                    >
                        ❌
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h4>
        Jami:
        <strong id="cart-total"><?= $total ?> so‘m</strong>
    </h4>

    <div class="d-flex gap-2 mt-3">
        <a href="<?= Url::to(['/cart/clear']) ?>" class="btn btn-outline-danger">
            Korzinkani tozalash
        </a>

        <?php if (Yii::$app->user->isGuest): ?>
            <a href="#"
               class="btn btn-success checkout-btn"
               data-guest="<?= Yii::$app->user->isGuest ? 1 : 0 ?>">
                ➡️ Buyurtmani rasmiylashtirish
            </a>
        <?php else: ?>
            <a href="<?= \yii\helpers\Url::to(['/checkout/index']) ?>"
               class="btn btn-success">
                ➡️ Buyurtmani rasmiylashtirish
            </a>
        <?php endif; ?>

    </div>

<?php endif; ?>



