<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>

        body {
            font-family: 'MyanmarFont', 'Myanmar Text', 'Padauk', 'Zawgyi-One', 'Tharlon', 'Masterpiece Uni Sans', sans-serif;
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

        .divider {
            border-top: 1px dashed #333;
            margin: 8px 0;
            padding-top: 8px;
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
            margin-bottom: 3px;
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

        .thank-you {
            font-weight: bold;
            margin: 5px 0;
        }

        .timestamp {
            font-size: 10px;
            color: #666;
        }

        .separator {
            border-top: 1px dashed #333;
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <div class="voucher">
        <!-- Header Section -->
        <div class="header">
            <div class="school-name">GLORY</div>
            <div style="font-size: 10px;">Education Center</div>
            <div class="voucher-title">
                {{ $type == 'collect' ? 'FEE COLLECTION' : 'FEE REFUND' }}
            </div>
            <div class="timestamp">
                {{ \Carbon\Carbon::now()->format('d/m/Y') }}
            </div>
        </div>

        <!-- Student Information -->
        <div class="info-row">
            <div class="label">Student:</div>
            <div class="value">{{ $fee->student->name }}</div>
        </div>

        <div class="info-row">
            <div class="label">Class:</div>
            <div class="value">{{ $fee->class->name }}</div>
        </div>

        <div class="info-row">
            <div class="label">Fee Title:</div>
            <div class="value">{{ $fee->title }}</div>
        </div>

        <div class="separator"></div>

        <!-- Transaction Details -->
        <div class="info-row">
            <div class="label">Type:</div>
            <div class="value">{{ $type == 'collect' ? 'COLLECTION' : 'REFUND' }}</div>
        </div>

        <div class="info-row">
            <div class="label">Voucher No:</div>
            <div class="value">{{ $voucherNo }}</div>
        </div>

        <div class="separator"></div>

        <!-- Amount Section - FIXED: Use totalAmount instead of history->amount -->
        <div class="amount-section">
            <div class="amount-label">
                {{ $type == 'collect' ? 'COLLECTED AMOUNT' : 'REFUND AMOUNT' }}
            </div>
            <div class="amount">
                {{ number_format($history->amount) }} MMK
            </div>
        </div>

        <!-- Note Section -->
        @if($history && $history->note)
        <div class="divider">
            <div style="font-weight: bold; margin-bottom: 3px;">Note:</div>
            <div style="font-size: 11px;">{{ $history->note }}</div>
        </div>
        @endif

        <!-- Footer -->
        <div class="footer">
            <div class="thank-you">Thank You!</div>
            <div>Glory Education Center</div>
            <div style="font-size: 9px; margin-top: 3px;">
                {{ \Carbon\Carbon::now()->format('d M Y') }}
            </div>
        </div>
    </div>

</body>

</html>