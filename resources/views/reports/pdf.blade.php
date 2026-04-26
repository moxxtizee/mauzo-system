<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Business Financial Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 30px; }
        .business-badge { background: #4f46e5; color: white; padding: 5px 15px; border-radius: 5px; font-weight: bold; display: inline-block; }
        .report-title { font-size: 24px; font-weight: 900; margin: 10px 0; text-transform: uppercase; letter-spacing: 1px; }
        .meta { color: #666; font-size: 12px; }
        
        .stats-grid { width: 100%; margin-bottom: 30px; }
        .stat-card { background: #f9fafb; padding: 10px; border-radius: 10px; border: 1px solid #e5e7eb; width: 31%; display: inline-block; margin-right: 1.5%; margin-bottom: 15px; vertical-align: top; }
        .stat-label { font-size: 9px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 5px; }
        .stat-value { font-size: 14px; font-weight: 900; color: #111827; }
        .stat-profit { color: #059669; }
        .stat-expense { color: #dc2626; }
        .stat-net { background: #4f46e5; color: white; border: none; }
        .stat-net .stat-label { color: rgba(255,255,255,0.7); }
        .stat-net .stat-value { color: white; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 11px; }
        th { background-color: #f3f4f6; color: #374151; padding: 10px; text-align: left; text-transform: uppercase; font-weight: bold; border-bottom: 2px solid #e5e7eb; }
        td { padding: 10px; border-bottom: 1px solid #f3f4f6; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #9ca3af; padding: 10px 0; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <div class="business-badge">MAUZO SYSTEM</div>
        <div class="report-title">Financial Performance Report</div>
        <div class="meta">Generated: {{ now()->format('d M, Y | H:i A') }}</div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Opening Stock Value</div>
            <div class="stat-value">{{ number_format($inventory['opening_stock_value']) }} TZS</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Current Stock Value</div>
            <div class="stat-value">{{ number_format($inventory['current_stock_value']) }} TZS</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Sales</div>
            <div class="stat-value">{{ number_format($totalSales) }} TZS</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Gross Profit</div>
            <div class="stat-value stat-profit">{{ number_format($totalProfit) }} TZS</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Expenses</div>
            <div class="stat-value stat-expense">{{ number_format($totalExpenses) }} TZS</div>
        </div>
        <div class="stat-card stat-net">
            <div class="stat-label">Net Profit</div>
            <div class="stat-value">{{ number_format($netProfit) }} TZS</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Revenue</th>
                <th>Profit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <tr>
                    <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                    <td style="font-weight: bold;">{{ strtoupper($sale->product->name) }}</td>
                    <td>{{ $sale->quantity }}</td>
                    <td>{{ number_format($sale->total_price) }}</td>
                    <td>{{ number_format($sale->profit) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} MAUZO SYSTEM - Professional Business Management Solutions
    </div>
</body>
</html>
