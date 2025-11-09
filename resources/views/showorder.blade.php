@extends('layouts.agentdashboard')
@section('title', 'Dashboard')

@section('content')


            <!-- Content -->
            <main class="p-12 space-y-12">
                <!-- Customer Detail -->
                <section>
                    <h2 class="text-lg font-semibold mb-6">Customers Detail</h2>

                    <div class="grid grid-cols-3 gap-y-6 gap-x-10 text-sm">
                        <div>
                            <div class="flex items-center gap-2 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" viewBox="0 0 24 24"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2Zm.75 14a.75.75 0 01-1.5 0v-5a.75.75 0 011.5 0Zm0-7a.75.75 0 11-1.5 0 .75.75 0 011.5 0Z"
                                          clip-rule="evenodd"/>
                                </svg>
                                <span>Name</span>
                            </div>
                            <p class="text-gray-600">{{ $order->name }}</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-2 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" viewBox="0 0 24 24"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2Zm.75 14a.75.75 0 01-1.5 0v-5a.75.75 0 011.5 0Zm0-7a.75.75 0 11-1.5 0 .75.75 0 011.5 0Z"
                                          clip-rule="evenodd"/>
                                </svg>
                                <span>Phone</span>
                            </div>
                            <p class="text-gray-600">{{ $order->mobile_number }}</p>
                        </div>

                        <div>
                            <div class="flex items-center gap-2 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" viewBox="0 0 24 24"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2Zm.75 14a.75.75 0 01-1.5 0v-5a.75.75 0 011.5 0Zm0-7a.75.75 0 11-1.5 0 .75.75 0 011.5 0Z"
                                          clip-rule="evenodd"/>
                                </svg>
                                <span>Email</span>
                            </div>
                            <p class="text-gray-600">{{ $order->email }}</p>
                        </div>

                        <div class="col-span-3">
                            <div class="flex items-center gap-2 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700" viewBox="0 0 24 24"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2Zm.75 14a.75.75 0 01-1.5 0v-5a.75.75 0 011.5 0Zm0-7a.75.75 0 11-1.5 0 .75.75 0 011.5 0Z"
                                          clip-rule="evenodd"/>
                                </svg>
                                <span>Address</span>
                            </div>
                            <p class="text-gray-600">{{ $order->address }}</p>
                        </div>
                    </div>
                </section>

                <!-- Order Data -->
                <section>
                    <h2 class="text-lg font-semibold mb-6">Order Data</h2>

                    <div class="grid grid-cols-3 gap-10 text-sm">
                        <div>
                            <p class="font-medium">Total</p>
                            <p class="text-gray-600">RM{{ number_format($order->total, 2) }}</p>
                        </div>

                     <div>
    <p class="font-medium">Pay Status</p>
    @php
        // Determine pay status based on order status
        $isPaid = strtolower($order->status) === 'approved';
    @endphp
    <span class="px-2 py-0.5 text-xs rounded font-semibold uppercase
        {{ $isPaid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}
    ">
        {{ $isPaid ? 'PAID' : 'UNPAID' }}
    </span>
</div>

                        <div>
                           <p class="font-medium">Order Processed</p>
<span class="font-semibold
    @if(strtolower($order->status) == 'pending') text-orange-500
    @elseif(strtolower($order->status) == 'approved') text-green-600
    @elseif(strtolower($order->status) == 'rejected') text-red-600
    @else text-gray-600
    @endif
">
    {{ ucfirst($order->status) }}
</span>
                        </div>

                        <div class="col-span-3">
                            <p class="font-medium">Paid On</p>
                            <p class="text-gray-600">
                                {{ \Carbon\Carbon::parse($order->paid_on)->format('d/m/Y g:i A') }}
                            </p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
@endsection
