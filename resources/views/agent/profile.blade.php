@extends('layouts.agentdashboard')

@section('title', 'Dashboard')

@section('content')
<div class="profile-section shadow-sm mx-auto" style="max-width:600px; padding:40px; border-radius:8px; background:white; border:1px solid #e5e7eb;">
    <div class="profile-header text-center">
        @if($agent && $agent->photo)
            <img src="{{ asset('images/agents/' . $agent->photo) }}" 
                 alt="Profile Photo"
                 style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:3px solid #16a34a; margin-bottom:15px;">
        @else
            <img src="{{ asset('images/default.png') }}" 
                 alt="Default Profile"
                 style="width:150px; height:150px; border-radius:50%; object-fit:cover; border:3px solid #16a34a; margin-bottom:15px;">
        @endif

        <h3 style="color:#111827; font-weight:600;">{{ $agent->name }}</h3>
        <p style="color:#6b7280; margin-bottom:20px;">{{ $agent->email }}</p>
    </div>

    <form method="POST" action="{{ route('agent.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="fw-semibold">Full Name</label>
            <input type="text" name="name" value="{{ $agent->name }}" class="form-control shadow-sm" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Email Address</label>
            <input type="email" name="email" value="{{ $agent->email }}" class="form-control shadow-sm" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Phone</label>
            <input type="text" name="phone" value="{{ $agent->phone }}" class="form-control shadow-sm" required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Change Profile Photo</label>
            <input type="file" name="photo" class="form-control shadow-sm">
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-semibold" style="background-color:#16a34a; border:none;">Save</button>
        </div>
    </form>
</div>
@endsection
