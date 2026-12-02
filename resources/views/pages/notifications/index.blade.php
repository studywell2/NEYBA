
@extends('layouts.app')

@section('content')

<div class="container py-4 py-lg-5">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Notifications</h3>
            <p class="text-muted mb-0">
                Stay updated with what's happening around your community.
            </p>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-check2-all me-1"></i>
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    {{-- NOTIFICATION SUMMARY --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary-subtle text-primary p-3">
                        <i class="bi bi-bell fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Unread notifications</div>
                        <h4 class="fw-bold mb-0">{{ $unreadCount }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success-subtle text-success p-3">
                        <i class="bi bi-inbox fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total notifications</div>
                        <h4 class="fw-bold mb-0">{{ $notifications->total() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- NOTIFICATION LIST --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0">Recent activity</h5>
        </div>

        <div class="card-body p-0">

            @forelse($notifications as $notification)

                @php
                    $data = $notification->data ?? [];

                    $title = $data['title'] ?? 'Notification';
                    $message = $data['message'] ?? '';
                    $url = $data['url'] ?? null;
                    $icon = $data['icon'] ?? 'bell';
                    $colour = $data['colour'] ?? 'primary';

                    $allowedIcons = [
                        'lightning-charge',
                        'exclamation-triangle',
                        'patch-check-fill',
                        'geo-alt',
                        'bell',
                        'people',
                        'broadcast'
                    ];

                    $allowedColours = [
                        'primary',
                        'success',
                        'warning',
                        'danger',
                        'info'
                    ];

                    if (!in_array($icon, $allowedIcons)) {
                        $icon = 'bell';
                    }

                    if (!in_array($colour, $allowedColours)) {
                        $colour = 'primary';
                    }
                @endphp

                <div class="notification-history-item {{ $notification->read_at ? '' : 'notification-unread' }}">

                    <div class="d-flex gap-3 align-items-start p-3 p-md-4">

                        {{-- ICON --}}
                        <div class="notification-history-icon bg-{{ $colour }}-subtle text-{{ $colour }}">
                            <i class="bi bi-{{ $icon }}"></i>
                        </div>

                        {{-- CONTENT --}}
                        <div class="flex-grow-1 min-width-0">

                            <div class="d-flex flex-wrap justify-content-between gap-2">

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        {{ $title }}

                                        @if(!$notification->read_at)
                                            <span class="badge bg-primary ms-1">New</span>
                                        @endif
                                    </h6>

                                    <p class="text-muted mb-2">
                                        {{ $message }}
                                    </p>
                                </div>

                                <small class="text-muted text-nowrap">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </small>

                            </div>

                            {{-- ACTIONS --}}
                            <div class="d-flex flex-wrap align-items-center gap-3 mt-2">

                                @if($url)
                                    <a href="{{ $url }}" class="small text-primary text-decoration-none fw-semibold">
                                        View details
                                        <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                @endif

                                @if(!$notification->read_at)
                                    <form
                                        action="{{ route('notifications.read', $notification->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-link btn-sm p-0 text-muted text-decoration-none">
                                            Mark as read
                                        </button>
                                    </form>
                                @endif

                                <form
                                    action="{{ route('notifications.destroy', $notification->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this notification?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-link btn-sm p-0 text-danger text-decoration-none">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5 px-3">

                    <div class="mb-3">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 3rem;"></i>
                    </div>

                    <h5 class="fw-bold">You're all caught up!</h5>

                    <p class="text-muted mb-0">
                        You don't have any notifications yet.
                        We'll let you know when something happens in your community.
                    </p>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($notifications->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
