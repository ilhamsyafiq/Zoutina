@extends('layouts.agentdashboard')

@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Order</h3>
        <div class="value">{{ $stats['total_order'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Order In Process</h3>
        <div class="value">{{ $stats['orders_in_process'] ?? 0 }}</div>
    </div>
    <div class="stat-card">
        <h3>Agent Count</h3>
        <div class="value">{{ $stats['agent_count'] ?? 0 }}</div>
    </div>
</div>

<div class="agents-card">
    <h3>Top 5 Agents</h3>
    <div class="agent-list">
        @forelse($topAgents as $agent)
            <div class="agent-item">
                <svg class="agent-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 
                        1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 
                        0 1.371 1.24.588 1.81l-3.976 
                        2.888a1 1 0 00-.363 1.118l1.518 
                        4.674c.3.922-.755 1.688-1.538 
                        1.118l-3.976-2.888a1 1 0 
                        00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 
                        1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 
                        1 0 00.951-.69l1.519-4.674z" />
                </svg>
                <span class="agent-name">{{ $agent->user->name ?? 'Unknown' }}</span>
            </div>
        @empty
            <div class="agent-item">
                <span class="agent-name" style="color:#6b7280;">No agents available</span>
            </div>
        @endforelse
    </div>
</div>
@endsection
