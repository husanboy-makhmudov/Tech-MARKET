<?php
$this->title = 'Admin Dashboard';
?>

<h1 class="mb-4">📊 Dashboard</h1>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <h6>🚚 Yetkazilganlar</h6>
                <h2><?=  $deliveredOrders ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <h6>🆕 Yangi buyurtmalar</h6>
                <h2><?= $newOrders ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6>✅ To‘langan</h6>
                <h2><?= $paidOrders ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-bg-danger h-100">
            <div class="card-body">
                <h6>❌ Bekor qilingan</h6>
                <h2><?= $cancelledOrders ?></h2>
            </div>
        </div>
    </div>

</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-body">
                <h5 class="text-success">💰 Jami tushum</h5>
                <h3><?= number_format($totalIncome, 0, '.', ' ') ?> so‘m</h3>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary">
            <div class="card-body">
                <h6>📦 Jami buyurtmalar</h6>
                <h2><?= $totalOrders ?></h2>
            </div>
        </div>
    </div>
</div>
