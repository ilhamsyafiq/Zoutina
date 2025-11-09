@extends('layouts.agentdashboard')
@section('title', 'Dashboard')

@section('content')


<div class="content-container">
    <!-- Product Image -->
    <img src="{{ asset('images/zp.png') }}" alt="Zouitina" class="product-image">

    <!-- Order Form -->
    <div class="order-form-card">
        <h2 class="form-title">Orders</h2>
        <p class="form-subtitle">Place Your Orders</p>

        <form method="POST" action="{{ route('stock') }}">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Name</label>
                <input type="text" class="form-input" id="name" name="name" placeholder="Fulan Bin Fulan" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="mobile_number">Mobile Number</label>
                <input type="text" class="form-input" id="mobile_number" name="mobile_number" placeholder="01********" value="{{ old('mobile_number') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Address</label>
                <input type="text" class="form-input" id="address" name="address" placeholder="Kota Bharu, Kelantan" value="{{ old('address') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-input" id="email" name="email" placeholder="Testing@Gmail.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Zouitina Prestige</label>
                <select class="form-select" name="product_type" required>
                    <option value="">Total</option>
                    <option value="1_bottle" {{ old('product_type') == '1_bottle' ? 'selected' : '' }}>1 Bottle - RM 150</option>
                    <option value="2_bottles" {{ old('product_type') == '2_bottles' ? 'selected' : '' }}>2 Bottles - RM 280</option>
                    <option value="3_bottles" {{ old('product_type') == '3_bottles' ? 'selected' : '' }}>3 Bottles - RM 400</option>
                    <option value="6_bottles" {{ old('product_type') == '6_bottles' ? 'selected' : '' }}>6 Bottles - RM 750</option>
                </select>
            </div>

            <button type="submit" class="btn-submit">Submit</button>
        </form>
    </div>
</div>
@endsection
