@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Online Payment Confirmations</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Online Payments</div></li>
            </ul>
        </div>

        @if (Session::has('success'))
            <p class="alert alert-success">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="alert alert-danger">{{ Session::get('error') }}</p>
        @endif

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap mb-20">
                <div class="modern-filter-tabs">
                    <span class="modern-tab active">All <span class="count-badge">{{ $counts['all'] }}</span></span>
                    <span class="modern-tab">Pending <span class="count-badge">{{ $counts['pending'] }}</span></span>
                    <span class="modern-tab">Received <span class="count-badge">{{ $counts['received'] }}</span></span>
                </div>
            </div>

            <div class="wg-table table-all-user">
                <div class="table-responsive modern-table-wrap">
                    <table class="table modern-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Reference #</th>
                                <th>GreenPay Account</th>
                                <th>Status</th>
                                <th>Confirmed By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="td-id">#{{ $payment->Order_ID }}</td>
                                    <td>
                                        <strong>{{ $payment->user->name ?? 'Unknown' }}</strong><br>
                                        <span style="font-size:12px; color:#64748b;">{{ $payment->user->email ?? '--' }}</span>
                                    </td>
                                    <td class="td-price">PHP {{ number_format($payment->total, 2) }}</td>
                                    <td><strong>{{ $payment->payment_reference_number }}</strong></td>
                                    <td>
                                        {{ $payment->greenpay_fullname ?? '--' }}<br>
                                        <span style="font-size:12px; color:#64748b;">{{ $payment->greenpay_mobile_number ?? '' }}</span>
                                    </td>
                                    <td>
                                        @if($payment->payment_status == 'payment_received')
                                            <span class="modern-badge bg-success-soft">Payment Received</span>
                                            <div style="font-size:11px; color:#64748b; margin-top:4px;">{{ $payment->payment_confirmed_at?->format('M d Y h:i A') }}</div>
                                        @elseif($payment->payment_status == 'pending')
                                            <span class="modern-badge bg-warning-soft">Pending</span>
                                        @else
                                            <span class="modern-badge bg-secondary-soft">{{ ucfirst($payment->payment_status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->paymentConfirmedBy->name ?? '--' }}</td>
                                    <td>
                                        @if($payment->payment_status == 'pending')
                                            <form action="{{ route('admin.online_payments.confirm', $payment->Order_ID) }}" method="POST" onsubmit="return confirm('Confirm this online payment?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="tf-button style-1">Confirm Payment</button>
                                            </form>
                                        @else
                                            <a href="{{ route('admin.order.details', $payment->Order_ID) }}" class="btn-action-pill">View Order</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center" style="padding:40px; color:#64748b;">No online payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $payments->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
