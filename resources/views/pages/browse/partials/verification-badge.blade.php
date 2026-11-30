
@if($report->verification_status === 'community_verified')

    <span class="badge bg-success">
        <i class="bi bi-patch-check-fill me-1"></i>
        Community verified
    </span>

@elseif($report->verification_status === 'disputed')

    <span class="badge bg-warning text-dark">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        Disputed
    </span>

@else

    <span class="badge bg-secondary">
        <i class="bi bi-clock me-1"></i>
        Unverified
    </span>

@endif
