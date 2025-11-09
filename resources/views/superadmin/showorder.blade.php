@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<main class="p-12 space-y-12">

    <!-- Pending Orders Section -->
    <section>
        <h2 class="text-xl font-bold mb-4">Pending Orders</h2>

        <!-- Success message -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($pendingOrders->isEmpty())
            <p>No pending orders found.</p>
        @else
            <table class="custom-table w-full">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Customer Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendingOrders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->name }}</td>
                            <td class="status">{{ ucfirst($order->status) }}</td>
                            <td>
                                <div class="action-buttons">
                                    <!-- Approve form -->
                                    <form action="{{ route('superadmin.approveOrder', $order->id) }}" method="POST" onsubmit="return confirm('Approve this order?');">
                                        @csrf
                                        <button type="submit" class="btn-approve">Approve</button>
                                    </form>

                                    <!-- Cancel form -->
                                    <form action="{{ route('superadmin.cancelOrder', $order->id) }}" method="POST" onsubmit="return confirm('Cancel this order?');">
                                        @csrf
                                        <button type="submit" class="btn-cancel">Cancel</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</main>
@endsection