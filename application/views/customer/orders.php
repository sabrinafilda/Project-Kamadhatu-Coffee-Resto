<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pesanan Saya</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            padding:30px;
        }

        .card{
            max-width:600px;
            margin:auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
        }

        .item-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:12px 0;
            border-bottom:1px solid #eee;
        }

        .item-name{
            font-weight:bold;
        }

        .item-qty{
            color:#777;
            font-size:14px;
        }

        .item-subtotal{
            font-weight:bold;
            color:#333;
        }

        .total-row{
            display:flex;
            justify-content:space-between;
            margin-top:20px;
            padding-top:15px;
            border-top:2px solid #333;
            font-size:18px;
            font-weight:bold;
        }

        .status-badge{
            display:inline-block;
            padding:4px 12px;
            border-radius:20px;
            font-size:14px;
            font-weight:bold;
            color:#fff;
        }

        .status-pending   { background:#ff9800; }
        .status-diproses  { background:#007bff; }
        .status-selesai   { background:#28a745; }
        .status-paid      { background:#28a745; }
        .status-batal     { background:#dc3545; }

        .btn{
            display:block;
            text-align:center;
            padding:12px;
            margin-top:20px;
            text-decoration:none;
            border-radius:5px;
            color:white;
            background:#6c757d;
        }

        .btn:hover{
            opacity:0.9;
        }
    </style>
</head>
<body>

<div class="card">

    <h2>Pesanan Saya</h2>

    <p><strong>Order ID :</strong> <?= $order->order_id ?></p>

    <p>
        <strong>Status :</strong>
        <span class="status-badge status-<?= strtolower($order->status) ?>">
            <?= ucfirst($order->status) ?>
        </span>
    </p>

    <p><strong>Tanggal Order :</strong>
        <?= date('d-m-Y H:i', strtotime($order->created_at)) ?>
    </p>

    <hr>

    <h3>Daftar Item</h3>

    <?php if (!empty($order->items)): ?>
        <?php foreach ($order->items as $item): ?>
            <div class="item-row">
                <div>
                    <div class="item-name"><?= $item->name ?></div>
                    <div class="item-qty">
                        <?= $item->qty ?> x Rp <?= number_format($item->price, 0, ',', '.') ?>
                    </div>
                </div>
                <div class="item-subtotal">
                    Rp <?= number_format($item->subtotal ?? ($item->qty * $item->price), 0, ',', '.') ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Tidak ada item dalam pesanan ini.</p>
    <?php endif; ?>

    <div class="total-row">
        <span>Total</span>
        <span>Rp <?= number_format($order->total, 0, ',', '.') ?></span>
    </div>

    <a class="btn" href="<?= site_url('menu') ?>">
        Pesan Lagi
    </a>

</div>

</body>
</html>