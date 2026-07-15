<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Invoice {{ $payment->id }}</title>
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/invoice/css/bootstrap.min.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/invoice/css/style.css') }}">
    <link rel="icon" href="{{ asset('frontend/assets/img/favicon.png') }}" type="image/x-icon"/>
    <style>
        body { background: #f4f6f8; color: #1f2937; }
        .tf-paid-badge { display: inline-block; padding: 6px 12px; border-radius: 999px; background: #d3f9d8; color: #2b8a3e; font-weight: 700; }
        .tf-invoice-note { background: #f8fafc; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px; }
        @media print {
            body { background: #fff; }
            .d-print-none { display: none !important; }
        }
    </style>
</head>
<body> </body>
<div class="invoice-16 invoice-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="invoice-inner-9" id="invoice_wrapper">
                    <div class="invoice-top">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="logo">
                                    <h1>TruckFlow</h1>
                                    <div class="text-secondary">Powered by Romansofts</div>
                                </div>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <div class="invoice">
                                    <h1>Invoice # <span>{{ substr($payment->id, 0, 8) }}</span></h1>
                                    <span class="tf-paid-badge">PAID</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="invoice-info">
                        <div class="row">
                            <div class="col-sm-6 mb-50">
                                <h4 class="inv-title-1">Billed to</h4>
                                <p class="inv-from-1">{{ $tenant->name }}</p>
                                <p class="inv-from-1">{{ $tenant->email }}</p>
                                <p class="inv-from-1">{{ $tenant->phone }}</p>
                                <p class="inv-from-2">{{ $tenant->address }}</p>
                            </div>
                            <div class="col-sm-6 text-sm-end mb-50">
                                <h4 class="inv-title-1">Invoice details</h4>
                                <p class="inv-from-1">Date: {{ $payment->paid_at?->format('M d, Y') ?? now()->format('M d, Y') }}</p>
                                <p class="inv-from-1">Cycle: {{ ucfirst($payment->billing_cycle ?: 'monthly') }}</p>
                                <p class="inv-from-1">Period: {{ $payment->period_starts_at?->format('M d, Y') ?? '-' }} to {{ $payment->period_ends_at?->format('M d, Y') ?? '-' }}</p>
                                <p class="inv-from-2">Reference: {{ $payment->transaction_reference ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="order-summary">
                        <div class="table-outer">
                            <table class="default-table invoice-table">
                                <thead>
                                    <tr>
                                        <th class="text-center">Description</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">{{ $planName }} subscription</td>
                                        <td class="text-center">Paid</td>
                                        <td class="text-center">{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-end"><strong>Total paid</strong></td>
                                        <td class="text-center"><strong>{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>

                <div class="invoice-btn-section clearfix d-print-none">
                    <a class="btn btn-lg btn-primary" href="{{ route('subscriptions.index') }}">Back</a>
                    <button class="btn btn-lg btn-download" onclick="window.print()">Download / Print</button>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
