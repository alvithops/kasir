<!DOCTYPE html>
<html>

<head>
    <title>Receipt - {{ $transaction->transaction_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 20px auto;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .items {
            margin: 20px 0;
        }

        .item {
            display: flex;
            justify-between;
            margin: 5px 0;
        }

        .totals {
            border-top: 2px solid #000;
            padding-top: 10px;
        }

        .total-line {
            display: flex;
            justify-between;
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Kasir POS</h2>
        <p>{{ $transaction->transaction_number }}</p>
        <p>{{ $transaction->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="items">
        @foreach($transaction->items as $item)
            <div class="item">
                <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <div class="totals">
        <div class="total-line">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="total-line">
            <span>Tax:</span>
            <span>Rp {{ number_format($transaction->tax, 0, ',', '.') }}</span>
        </div>
        <div class="total-line">
            <span>Discount:</span>
            <span>Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
        </div>
        <div class="total-line" style="font-weight: bold; font-size: 1.2em;">
            <span>Total:</span>
            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <p>Thank you for your purchase!</p>
        <button onclick="window.print()"
            style="padding: 10px 20px; background: #4F46E5; color: white; border: none; border-radius: 5px; cursor: pointer;">Print
            Receipt</button>
    </div>
</body>

</html>