
@extends('layouts.app')

@section('title', 'My Reports | NEYBA')

@section('content')

<style>
    .my-reports-page {
        background: #F5F4FA;
        min-height: 100vh;
        padding: 35px 0 60px;
    }

    .my-reports-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .my-reports-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .my-reports-eyebrow {
        color: #7047D7;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .my-reports-title {
        color: #242333;
        font-size: 30px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .my-reports-subtitle {
        color: #77758A;
        font-size: 14px;
        margin: 0;
    }

    .my-reports-create-btn {
        background: #7047D7;
        color: #fff;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: .2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .my-reports-create-btn:hover {
        background: #4B1FA8;
        color: #fff;
        transform: translateY(-1px);
    }

    .my-reports-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 28px;
    }

    .my-reports-stat {
        background: #fff;
        border: 1px solid #ECEAF2;
        border-radius: 14px;
        padding: 19px;
        min-width: 0;
    }

    .my-reports-stat-label {
        color: #77758A;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .my-reports-stat-number {
        color: #242333;
        font-size: 27px;
        line-height: 1;
        font-weight: 750;
    }

    .my-reports-stat-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }

    .my-reports-panel {
        background: #fff;
        border: 1px solid #ECEAF2;
        border-radius: 16px;
        overflow: hidden;
    }

    .my-reports-panel-header {
        padding: 23px 25px;
        border-bottom: 1px solid #ECEAF2;
    }

    .my-reports-panel-title {
        color: #242333;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .my-reports-panel-description {
        color: #77758A;
        font-size: 13px;
        margin: 0;
    }

    .my-reports-filters {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 25px;
        border-bottom: 1px solid #ECEAF2;
        flex-wrap: wrap;
    }

    .my-reports-search {
        flex: 1;
        min-width: 220px;
        position: relative;
    }

    .my-reports-search input {
        width: 100%;
        height: 43px;
        border: 1px solid #ECEAF2;
        border-radius: 9px;
        padding: 0 14px;
        color: #242333;
        outline: none;
        font-size: 13px;
    }

    .my-reports-search input:focus,
    .my-reports-filter-select:focus {
        border-color: #7047D7;
        box-shadow: 0 0 0 3px rgba(112, 71, 215, .08);
    }

    .my-reports-filter-select {
        height: 43px;
        min-width: 155px;
        border: 1px solid #ECEAF2;
        border-radius: 9px;
        padding: 0 12px;
        color: #4A4859;
        background: #fff;
        outline: none;
        font-size: 13px;
    }

    .my-reports-filter-btn {
        height: 43px;
        padding: 0 18px;
        border: none;
        border-radius: 9px;
        background: #7047D7;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }

    .my-reports-clear-btn {
        color: #77758A;
        font-size: 13px;
        text-decoration: none;
        padding: 8px;
    }

    .my-reports-clear-btn:hover {
        color: #7047D7;
    }

    .my-report-card {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 23px 25px;
        border-bottom: 1px solid #F0EEF5;
        transition: background .2s ease;
    }

    .my-report-card:last-child {
        border-bottom: none;
    }

    .my-report-card:hover {
        background: #FCFBFE;
    }

    .my-report-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EEE8FC;
        color: #7047D7;
        border-radius: 12px;
        font-size: 20px;
        font-weight: 700;
    }

    .my-report-content {
        flex: 1;
        min-width: 0;
    }

    .my-report-title {
        color: #242333;
        font-size: 16px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 6px;
        overflow-wrap: anywhere;
    }

    .my-report-title:hover {
        color: #7047D7;
    }

    .my-report-location {
        color: #77758A;
        font-size: 12px;
        margin-bottom: 11px;
    }

    .my-report-meta {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        color: #77758A;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .my-report-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .my-report-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .2px;
    }

    .my-report-badge.pending {
        color: #9A6700;
        background: #FFF4D6;
    }

    .my-report-badge.verified {
        color: #137A4D;
        background: #DDF7E9;
    }

    .my-report-badge.disputed {
        color: #A13B35;
        background: #FCE8E6;
    }

    .my-report-badge.rejected {
        color: #A13B35;
        background: #FCE8E6;
    }

    .my-report-badge.expired {
        color: #666477;
        background: #ECEBF1;
    }

    .my-report-badge.unverified {
        color: #6250A4;
        background: #EEE8FC;
    }

    .my-report-view {
        flex-shrink: 0;
        align-self: center;
        color: #7047D7;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .my-report-view:hover {
        color: #4B1FA8;
    }

    .my-reports-empty {
        text-align: center;
        padding: 65px 20px;
    }

    .my-reports-empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #EEE8FC;
        color: #7047D7;
        border-radius: 18px;
        margin: 0 auto 18px;
        font-size: 27px;
    }

    .my-reports-empty h3 {
        color: #242333;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .my-reports-empty p {
        color: #77758A;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .my-reports-pagination {
        padding: 20px 25px;
        border-top: 1px solid #ECEAF2;
    }

    .my-reports-alert {
        border-radius: 10px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .my-reports-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .my-reports-page {
            padding: 25px 0 45px;
        }

        .my-reports-container {
            padding: 0 14px;
        }

        .my-reports-title {
            font-size: 25px;
        }

        .my-reports-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .my-reports-stat {
            padding: 15px;
        }

        .my-reports-stat-number {
            font-size: 23px;
        }

        .my-reports-panel-header {
            padding: 19px;
        }

        .my-reports-filters {
            padding: 15px;
        }

        .my-reports-search {
            flex-basis: 100%;
        }

        .my-reports-filter-select {
            flex: 1;
            min-width: 0;
        }

        .my-report-card {
            padding: 18px 15px;
            gap: 11px;
        }

        .my-report-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .my-report-title {
            font-size: 14px;
        }

        .my-report-view {
            font-size: 11px;
        }

        .my-report-meta {
            gap: 9px;
        }
    }
</style>

<div class="my-reports-page">
    <div class="my-reports-container">

        {{-- PAGE HEADER --}}
        <div class="my-reports-header">
            <div>
                <div class="my-reports-eyebrow">Your NEYBA activity</div>

                <h1 class="my-reports-title">My Reports</h1>

                <p class="my-reports-subtitle">
                    Manage and follow up on the reports you've shared with your community.
                </p>
            </div>

            <a href="{{ route('reports.create') }}"
               class="my-reports-create-btn">
                <span>＋</span>
                Create a Report
            </a>
        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('status'))
            <div class="alert alert-success my-reports-alert">
                {{ session('status') }}
            </div>
        @endif


        {{-- REPORT STATISTICS --}}
        <div class="my-reports-stats">

            <div class="my-reports-stat">
                <div class="my-reports-stat-label">Total Reports</div>
                <div class="my-reports-stat-number">
                    {{ number_format($stats['total']) }}
                </div>
            </div>

            <div class="my-reports-stat">
                <div class="my-reports-stat-label">
                    <span class="my-reports-stat-indicator"
                          style="background:#E5A000;"></span>
                    Pending
                </div>
                <div class="my-reports-stat-number">
                    {{ number_format($stats['pending']) }}
                </div>
            </div>

            <div class="my-reports-stat">
                <div class="my-reports-stat-label">
                    <span class="my-reports-stat-indicator"
                          style="background:#19A66A;"></span>
                    Community Verified
                </div>
                <div class="my-reports-stat-number">
                    {{ number_format($stats['verified']) }}
                </div>
            </div>

            <div class="my-reports-stat">
                <div class="my-reports-stat-label">
                    <span class="my-reports-stat-indicator"
                          style="background:#D9534F;"></span>
                    Disputed
                </div>
                <div class="my-reports-stat-number">
                    {{ number_format($stats['disputed']) }}
                </div>
            </div>

            <div class="my-reports-stat">
                <div class="my-reports-stat-label">
                    <span class="my-reports-stat-indicator"
                          style="background:#8A8799;"></span>
                    Expired
                </div>
                <div class="my-reports-stat-number">
                    {{ number_format($stats['expired']) }}
                </div>
            </div>

        </div>


        {{-- REPORTS PANEL --}}
        <div class="my-reports-panel">

            <div class="my-reports-panel-header">
                <h2 class="my-reports-panel-title">Your submitted reports</h2>

                <p class="my-reports-panel-description">
                    View your reports and monitor community feedback.
                </p>
            </div>


            {{-- SEARCH AND FILTER --}}
            <form method="GET"
                  action="{{ route('my-reports.index') }}"
                  class="my-reports-filters">

                <div class="my-reports-search">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search your reports..."
                        aria-label="Search your reports"
                    >
                </div>

                <select name="status"
                        class="my-reports-filter-select"
                        aria-label="Filter reports by status">

                    <option value="all"
                        {{ $selectedStatus === 'all' ? 'selected' : '' }}>
                        All Reports
                    </option>

                    <option value="pending"
                        {{ $selectedStatus === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="verified"
                        {{ $selectedStatus === 'verified' ? 'selected' : '' }}>
                        Community Verified
                    </option>

                    <option value="disputed"
                        {{ $selectedStatus === 'disputed' ? 'selected' : '' }}>
                        Disputed
                    </option>

                    <option value="rejected"
                        {{ $selectedStatus === 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                    <option value="expired"
                        {{ $selectedStatus === 'expired' ? 'selected' : '' }}>
                        Expired
                    </option>
                </select>

                <button type="submit" class="my-reports-filter-btn">
                    Apply
                </button>

                @if($search !== '' || $selectedStatus !== 'all')
                    <a href="{{ route('my-reports.index') }}"
                       class="my-reports-clear-btn">
                        Clear filters
                    </a>
                @endif

            </form>


            {{-- REPORT LIST --}}
            @forelse($myReports as $report)

                @php
                    $isExpired = $report->status === 'expired'
                        || (
                            $report->expires_at
                            && $report->expires_at->isPast()
                        );

                    if ($report->status === 'rejected') {
                        $moderationLabel = 'Rejected';
                        $moderationClass = 'rejected';
                    } elseif ($isExpired) {
                        $moderationLabel = 'Expired';
                        $moderationClass = 'expired';
                    } elseif ($report->status === 'verified') {
                        $moderationLabel = 'Approved';
                        $moderationClass = 'verified';
                    } else {
                        $moderationLabel = 'Pending review';
                        $moderationClass = 'pending';
                    }

                    if ($report->verification_status === 'community_verified') {
                        $verificationLabel = 'Community verified';
                        $verificationClass = 'verified';
                    } elseif ($report->verification_status === 'disputed') {
                        $verificationLabel = 'Disputed';
                        $verificationClass = 'disputed';
                    } else {
                        $verificationLabel = 'Unverified';
                        $verificationClass = 'unverified';
                    }
                @endphp

                <div class="my-report-card">

                    <div class="my-report-icon">
                        <span>◎</span>
                    </div>

                    <div class="my-report-content">

                        <a href="{{ route('reports.show', $report) }}"
                           class="my-report-title">
                            {{ $report->title }}
                        </a>

                        <div class="my-report-location">
                            {{ $report->category?->name ?? 'General report' }}

                            @if($report->neighbourhood)
                                · {{ $report->neighbourhood->name }}

                                @if($report->neighbourhood->lga)
                                    , {{ $report->neighbourhood->lga->name }}
                                @endif
                            @endif
                        </div>

                        <div class="my-report-meta">
                            <span>
                                Reported:
                                {{ $report->reported_at
                                    ? $report->reported_at->format('M d, Y')
                                    : $report->created_at->format('M d, Y') }}
                            </span>

                            @if($report->condition)
                                <span>
                                    Condition: {{ ucfirst($report->condition) }}
                                </span>
                            @endif

                            <span>
                                {{ $report->confirmations_count }} community responses
                            </span>
                        </div>

                        <div class="my-report-badges">

                            <span class="my-report-badge {{ $moderationClass }}">
                                {{ $moderationLabel }}
                            </span>

                            <span class="my-report-badge {{ $verificationClass }}">
                                {{ $verificationLabel }}
                            </span>

                        </div>

                    </div>

                    <a href="{{ route('reports.show', $report) }}"
                       class="my-report-view">
                        View →
                    </a>

                </div>

            @empty

                {{-- EMPTY STATE --}}
                <div class="my-reports-empty">

                    <div class="my-reports-empty-icon">
                        ◎
                    </div>

                    @if($search !== '' || $selectedStatus !== 'all')

                        <h3>No matching reports found</h3>

                        <p>
                            We couldn't find any reports matching your search or selected filter.
                        </p>

                        <a href="{{ route('my-reports.index') }}"
                           class="my-reports-create-btn">
                            Clear Filters
                        </a>

                    @else

                        <h3>You haven't submitted any reports yet</h3>

                        <p>
                            Share useful local information with your community by creating your first report.
                        </p>

                        <a href="{{ route('reports.create') }}"
                           class="my-reports-create-btn">
                            Create Your First Report
                        </a>

                    @endif

                </div>

            @endforelse


            {{-- PAGINATION --}}
            @if($myReports->hasPages())
                <div class="my-reports-pagination">
                    {{ $myReports->links() }}
                </div>
            @endif

        </div>

    </div>
</div>

@endsection
