@extends('layouts.app')
@section('content')
<style>
    body { background:#fff !important; font-family: Arial, sans-serif; color:#111; }
    .invoice-wrap { max-width: 980px; margin: 50px auto; padding: 40px; border: 1px solid #e5e7eb; }
    .invoice-head { display:flex; justify-content:space-between; gap:20px; border-bottom:2px solid #111; padding-bottom:20px; margin-bottom:30px; }
    .invoice-title { font-size:32px; font-weight:800; letter-spacing:.08em; margin:0; }
    .invoice-meta { text-align:right; font-size:13px; line-height:1.7; }
    .invoice-grid { display:grid; grid-template-columns:1fr 1fr; gap:30px; margin-bottom:30px; }
    .invoice-box h6 { font-size:12px; text-transform:uppercase; letter-spacing:.12em; margin-bottom:10px; font-weight:800; }
    .invoice-box p { font-size:13px; line-height:1.7; margin:0; color:#374151; }
    .invoice-table { width:100%; border-collapse:collapse; margin-bottom:25px; }
    .invoice-table th { text-align:left; font-size:11px; text-transform:uppercase; letter-spacing:.08em; border-bottom:1px solid #111; padding:12px; }
    .invoice-table td { padding:14px 12px; border-bottom:1px solid #e5e7eb; font-size:13px; }
    .text-right { text-align:right; }
    .invoice-total { max-width:360px; margin-left:auto; font-size:14px; }
    .invoice-total div { display:flex; justify-content:space-between; padding:8px 0; }
    .invoice-total .grand { border-top:2px solid #111; font-size:18px; font-weight:800; margin-top:8px; padding-top:14px; }
    .invoice-actions { display:flex; justify-content:flex-end; gap:12px; margin-top:30px; }
    .invoice-btn { border:1px solid #111; background:#111; color:#fff; padding:12px 22px; border-radius:4px; text-decoration:none; font-size:12px; font-weight:700; text-transform:uppercase; }
    .invoice-btn.secondary { background:#fff; color:#111; }
    @media print {
        .header, footer, .footer-mobile, .invoice-actions { display:none !important; }
        .invoice-wrap { border:none; margin:0; max-width:none; }
    }
</style>

<main class="invoice-wrap">
    <div class="invoice-head">
        <div>
            <h1 class="invoice-title">ABACART</h1>
            <p style="font-size:13px; color:#6b7280; margin:8px 0 0;">Official Order Invoice</p>
        </div>
        <div class="invoice-meta">
            <strong>Invoice #{{ $order->Order_ID }}</strong><br>
            Order Date: {{ $order->created_at->format('M d Y h:i A') }}<br>
            Payment: {{ $order->payment_mode == 'greenpay' ? 'GreenPay' : strtoupper($order->payment_mode) }} / {{ $order->payment_status == 'payment_received' ? 'Payment Received' : ucfirst($order->payment_status) }}<br>
            Order Status: {{ ucfirst($order->order_status) }}
        </div>
    </div>

    <div class="invoice-grid">
        <div class="invoice-box">
            <h6>Billed To</h6>
            <p>
                {{ $order->user->name ?? 'Customer' }}<br>
                {{ $order->user->email ?? '' }}<br>
                {{ $order->user->phone_number ?? $order->user->mobile ?? '' }}
            </p>
        </div>
        <div class="invoice-box">
            <h6>Delivery Address</h6>
            <p>
                @if($address)
                    {{ $address->Zone_Street_HouseNumber }}<br>
                    {{ $address->Barangay }}, {{ $address->City }}<br>
                    {{ $address->Province }}
                @else
                    No address mapped.
                @endif
            </p>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th class="text-right">Price</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orderItems as $item)
                <tr>
                    <td><strong>{{ $item->product->product_name ?? 'Deleted Product' }}</strong></td>
                    <td>{{ $item->product->SKU ?? '--' }}</td>
                    <td class="text-right">PHP {{ number_format($item->price, 2) }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">PHP {{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="invoice-total">
        <div><span>Subtotal</span><strong>PHP {{ number_format($order->subtotal, 2) }}</strong></div>
        <div><span>Discount</span><strong>- PHP {{ number_format($order->discount, 2) }}</strong></div>
        <div><span>Tax</span><strong>PHP {{ number_format($order->tax, 2) }}</strong></div>
        <div class="grand"><span>Total</span><span>PHP {{ number_format($order->total, 2) }}</span></div>
    </div>

    <div class="invoice-actions">
        <a href="{{ route('user.order.details', $order->Order_ID) }}" class="invoice-btn secondary">Back to Order</a>
        <button onclick="window.print()" class="invoice-btn">Print Invoice</button>
    </div>
</main>
@endsection
