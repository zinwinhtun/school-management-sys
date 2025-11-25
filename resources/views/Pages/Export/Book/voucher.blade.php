<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            line-height: 1.3;
        }

        .voucher {
            width: 70mm;
            margin: 0 auto;
            border: 1px dashed #333;
            padding: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px double #333;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .voucher-title {
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
            padding: 1px 0;
        }

        .label {
            font-weight: bold;
            min-width: 60px;
        }

        .value {
            text-align: right;
            flex: 1;
            margin-left: 10px;
        }

        .separator {
            border-top: 1px dashed #333;
            margin: 5px 0;
        }

        .book-list {
            margin: 8px 0;
        }

        .book-item {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .amount-section {
            text-align: center;
            margin: 10px 0;
            padding: 8px;
            border: 1px solid #333;
            border-radius: 5px;
        }

        .amount-label {
            font-size: 11px;
        }

        .amount {
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 10px;
            border-top: 1px dashed #333;
            padding-top: 8px;
        }
    </style>
</head>

<body>

    <div class="voucher">

        <!-- Header Section -->
        <div class="header">
            <div class="school-name">GLORY</div>
            <div style="font-size: 10px;">Education Center</div>
            <div class="voucher-title">BOOK SALE INVOICE</div>
            <div class="timestamp">
                {{ now()->format('d/m/Y') }}
            </div>
        </div>

        <!-- Student Information -->
        <div class="info-row">
            <div class="label">Student:</div>
            <div class="value">{{ $student->name }}</div>
        </div>

        <div class="info-row">
            <div class="label">Class:</div>
            <div class="value">{{ $student->classType->name ?? 'N/A' }}</div>
        </div>

        <div class="separator"></div>

        <!-- Voucher No -->
        <div class="info-row">
            <div class="label">Voucher No:</div>
            <div class="value">{{ $voucherNo }}</div>
        </div>

        <div class="separator"></div>

        <!-- Book List -->
        <div class="book-list">
            <div style="font-weight: bold; margin-bottom: 5px;">BOOKS SOLD:</div>

            @php
                $total = 0;
            @endphp

            @foreach($cart as $item)
                <div class="book-item">
                    <div>{{ $item['book_title'] }}</div>
                    <div>{{ $item['quantity'] }} x {{ number_format($item['price']) }}</div>
                </div>

                @php
                    $total += $item['total_price'];
                @endphp
            @endforeach
        </div>

        <!-- Total Amount -->
        <div class="amount-section">
            <div class="amount-label">TOTAL AMOUNT</div>
            <div class="amount">{{ number_format($total) }} MMK</div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div><strong>Thank You!</strong></div>
            <div>Glory Education Center</div>
            <div>{{ now()->format('d M Y') }}</div>
        </div>

    </div>

</body>

</html>
