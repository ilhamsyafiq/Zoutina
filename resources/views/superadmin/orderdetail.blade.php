@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- Orders Container -->
<div class="user-table-container">
    <h2 class="text-xl font-semibold mb-4">Approved & Cancelled Orders</h2>

    @if ($orders->isEmpty())
        <p>No approved or cancelled orders found.</p>
    @else
        <table class="user-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer Name</th>
                    <th>Status</th>
                    <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->name }}</td>
                        <td class="{{ $order->status == 'approved' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
                            {{ ucfirst($order->status) }}
                        </td>
                        <td>{{ $order->updated_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
