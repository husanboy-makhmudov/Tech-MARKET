<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use common\models\Favorite;
use common\models\Order;


$favCount = 0;
if (!Yii::$app->user->isGuest) {
    $favCount = Favorite::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->count();
}

$orderCount = 0;

if (!Yii::$app->user->isGuest) {
    $orderCount = Order::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->andWhere(['in', 'status', [0, 1]])
        ->count();
}


AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>


<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="cart-toast" class="toast align-items-center text-bg-success border-0">
        <div class="d-flex">
            <div class="toast-body" id="cart-toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>


<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="favorite-toast" class="toast text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="favorite-toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="auth-toast" class="toast align-items-center text-bg-warning border-0">
        <div class="d-flex">
            <div class="toast-body" id="auth-toast-body">
                Buyurtma berish uchun ro‘yxatdan o‘ting
            </div>
            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>


<header>
    <?php
    NavBar::begin([
        'brandLabel' => 'Texno market',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
        ],
    ]);
    $menuItems = [
        ['label' => 'Asosiy', 'url' => ['/site/index']],
        ['label' => 'Biz haqimizda', 'url' => ['/site/about']],
        ['label' => 'Aloqa', 'url' => ['/site/contact']],
    ];

    if (!Yii::$app->user->isGuest) {
        $menuItems[] = [
            'label' =>
                '<span class="kabinet-icon position-relative d-inline-block">
            👤' .
                (
                $orderCount > 0
                    ? '<span class="kabinet-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">'
                    . $orderCount .
                    '</span>'
                    : ''
                ) .
                '</span>
        <span class="ms-1">Kabinet</span>',
            'encode' => false, // MUHIM
            'items' => [
                ['label' => '📦 Mening buyurtmalarim', 'url' => ['/cabinet/orders']],
            ],
        ];

    }
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => "Ro'yxatdan o'tish", 'url' => ['/site/signup']];
    }


    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0'],
        'items' => $menuItems,
    ]);

    ?>

    <?php
    $cart = Yii::$app->session->get('cart', []);
    $cartCount = 0;
    foreach ($cart as $item) {
        $cartCount += $item['qty'];
    }
    ?>


    <div class="d-flex align-items-center ms-auto gap-3">

        <!-- ❤️ FAVORITES -->
        <a class="nav-link position-relative text-white px-2"
           href="<?= \yii\helpers\Url::to(['/favorite/index']) ?>">

            ❤️
            <span
                    id="favorite-badge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="<?= $favCount > 0 ? '' : 'display:none' ?>"
            >
            <?= $favCount ?>
        </span>
        </a>

        <!-- 🛒 CART -->
        <a class="nav-link position-relative text-white px-2"
           href="<?= \yii\helpers\Url::to(['/cart/index']) ?>">

            🛒
            <span
                    id="cart-badge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="<?= $cartCount > 0 ? '' : 'display:none' ?>"
            >
            <?= $cartCount ?>
        </span>
        </a>

        <!-- 🔍 SEARCH -->
        <div class="d-flex align-items-center">
            <input
                    id="search-input"
                    class="form-control form-control-sm me-1"
                    type="search"
                    placeholder="Qidirish..."
            >
            <button
                    class="btn btn-outline-light btn-sm"
                    onclick="
            const v = document.getElementById('search-input').value;
            if (v) location.href = '/product/search?ProductSearch[name]=' + encodeURIComponent(v);
        "
                    type="button"
            >
                🔍
            </button>
        </div>


    </div>



    <?php
    if (Yii::$app->user->isGuest) {
        echo Html::tag('div',Html::a('Kirish',['/site/login'],['class' => ['btn btn-link login text-decoration-none']]),['class' => ['d-flex']]);
    } else {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
            . Html::submitButton(
                'Chiqish (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout text-decoration-none']
            )
            . Html::endForm();
    }
    NavBar::end();
    ?>

</header>

<main role="main" class="flex-shrink-0">
    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
        <p class="float-end"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();

