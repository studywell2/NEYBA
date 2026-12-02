
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#35116F">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'NEYBA - Your Local Intelligence App')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="neyba-app">

        {{-- SHARED HEADER --}}
        <header class="neyba-header">
            <div class="container-fluid">

                <div class="header-inner">

                    <a href="{{ route('home') }}"
                        class="brand neyba-brand"
                        aria-label="NEYBA Home">

                        <img
                            src="{{ asset('images/brand/neyba-logo.png') }}"
                            alt="NEYBA symbol"
                            class="neyba-brand-logo">

                        <h2 class="neyba-brand-name">NEYBA</h2>

                    </a>

                    <div class="header-actions">

                        {{-- SEARCH --}}
                        <button class="header-icon-btn"
                            type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#searchModal"
                            aria-label="Search">

                            <i class="bi bi-search"></i>

                        </button>

                        {{-- ASK NEYBA --}}
                        <button class="header-icon-btn"
                            type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#askNeybaModal"
                            aria-label="Ask NEYBA">

                            <i class="bi bi-stars"></i>

                        </button>

                        {{-- NOTIFICATIONS --}}
                        @auth
                            <div class="dropdown notification-dropdown">

                                <button class="header-icon-btn notification-trigger" type="button" id="notificationDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications"
                                    data-latest-url="{{ route('notifications.latest') }}" data-count-url="{{ route('notifications.unread-count') }}"
                                    data-read-all-url="{{ route('notifications.read-all') }}" data-read-url="{{ url('/notifications') }}">
                                    <i class="bi bi-bell"></i>
                                    <span class="notification-count" id="notificationCount" style="display: none;">0</span>
                                </button>

                                <div class="dropdown-menu dropdown-menu-end notification-menu">

                                    <div class="notification-heading">
                                        <strong>Notifications</strong>

                                        <button type="button" id="markAllRead">
                                            Mark all as read
                                        </button>
                                    </div>

                                    <div id="notificationList" aria-live="polite" aria-busy="false">
                                        <div class="notification-loading">
                                            <span class="spinner-border spinner-border-sm"></span>
                                            <span>Loading notifications...</span>
                                        </div>
                                    </div>

                                    <div class="notification-footer">
                                        <a href="{{ route('notifications.index') }}">
                                            View all notifications
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endauth

                        {{-- AUTHENTICATED USER PROFILE --}}
                        @auth

                            <div class="dropdown">

                                <button class="profile-trigger"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="User profile">

                                    @if(auth()->user()->profile_photo_url)
                                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}"
                                            class="user-avatar user-avatar-image">
                                    @else
                                        <span class="user-avatar">
                                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                        </span>
                                    @endif

                                </button>

                                <div class="dropdown-menu dropdown-menu-end profile-menu">

                                    <div class="profile-menu-header">

                                        <div class="profile-menu-user">

                                            @if(auth()->user()->profile_photo_url)
                                                <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="profile-menu-avatar">
                                            @else
                                                <span class="profile-menu-avatar profile-menu-avatar-initial">
                                                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                                </span>
                                            @endif

                                            <div class="profile-menu-user-info">
                                                <strong>{{ auth()->user()->name }}</strong>
                                                <small>{{ auth()->user()->email }}</small>
                                            </div>

                                        </div>

                                    </div>

                                    {{-- DASHBOARD --}}
                                    <a class="dropdown-item"
                                        href="{{ route('dashboard') }}">

                                        <i class="bi bi-speedometer2"></i>
                                        Dashboard

                                    </a>

                                    <div class="dropdown-divider"></div>

                                    {{-- USER PROFILE --}}
                                    <a class="dropdown-item"
                                        href="{{ route('profile.show') }}">

                                        <i class="bi bi-person"></i>
                                        My Profile

                                    </a>

                                    {{-- MY REPORTS --}}
                                    <a class="dropdown-item {{ request()->routeIs('my-reports.*') ? 'active' : '' }}"
                                        href="{{ route('my-reports.index') }}">

                                        <i class="bi bi-file-earmark-text"></i>
                                        My Reports

                                    </a>

                                    {{-- SAVED LOCATIONS --}}
                                    <a class="dropdown-item"
                                        href="{{ route('saved-locations.index') }}">

                                        <i class="bi bi-bookmark"></i>
                                        Saved Locations

                                    </a>

                                    {{-- ACCOUNT SETTINGS --}}
                <a class="dropdown-item" href="{{ route('profile.show') }}">

                        <i class="bi bi-gear"></i>
                        Account Settings

                                    </a>
                                    <div class="dropdown-divider"></div>

                                    {{-- LOGOUT --}}
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf

                                        <button class="dropdown-item text-danger"
                                            type="submit">

                                            <i class="bi bi-box-arrow-right"></i>
                                            Logout

                                        </button>
                                    </form>

                                </div>

                            </div>

                        @else

                            {{-- GUEST AUTHENTICATION LINKS --}}
                            <div class="d-flex align-items-center gap-2">

                                <a href="{{ route('login') }}"
                                    class="btn btn-sm btn-outline-light">

                                    Sign In

                                </a>

                                <a href="{{ route('register') }}"
                                    class="btn btn-sm btn-light">

                                    Join NEYBA

                                </a>

                            </div>

                        @endauth

                    </div>

                </div>

                {{-- DATABASE-DRIVEN LOCATION SELECTOR --}}
                <div class="header-location">

                    <div class="dropdown location-dropdown">

                        <button class="location-selector dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <i class="bi bi-geo-alt"></i>

                            <span id="selectedLocation">

                                @if($selectedNeighbourhood)
                                    {{ $selectedNeighbourhood->name }},
                                    {{ $selectedNeighbourhood->lga->name }}
                                @else
                                    Choose your area
                                @endif

                            </span>

                            <i class="bi bi-chevron-down ms-auto"></i>

                        </button>

                        <ul class="dropdown-menu location-menu">

                            @forelse($neybaNeighbourhoods->groupBy('lga.name') as $lgaName => $neighbourhoods)

                                <li>
                                    <h6 class="dropdown-header">
                                        {{ $lgaName }}
                                    </h6>
                                </li>

                                @foreach($neighbourhoods as $neighbourhood)

                                    <li>

                                        <form method="POST"
                                            action="{{ route('location.store') }}">

                                            @csrf

                                            <input type="hidden"
                                                name="neighbourhood_id"
                                                value="{{ $neighbourhood->id }}">

                                            <button
                                                class="dropdown-item location-option {{ $selectedNeighbourhood && $selectedNeighbourhood->id === $neighbourhood->id ? 'active' : '' }}"
                                                type="submit">

                                                {{ $neighbourhood->name }}

                                                @if($selectedNeighbourhood && $selectedNeighbourhood->id === $neighbourhood->id)
                                                    <i class="bi bi-check2 ms-2"></i>
                                                @endif

                                            </button>

                                        </form>

                                    </li>

                                @endforeach

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                            @empty

                                <li>
                                    <span class="dropdown-item-text text-muted">
                                        No locations available yet.
                                    </span>
                                </li>

                            @endforelse

                        </ul>

                    </div>

                </div>

            </div>
        </header>

        {{-- INDIVIDUAL PAGE CONTENT --}}
        <main class="neyba-page-content">
            @yield('content')
        </main>

        {{-- SHARED MOBILE BOTTOM NAVIGATION --}}
        <nav class="neyba-bottom-nav" aria-label="Main navigation">

            {{-- HOME --}}
            <a href="{{ route('home') }}"
                class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">

                <i class="bi bi-house"></i>
                <span>Home</span>

            </a>

            {{-- EXPLORE --}}
<a href="{{ route('explore.index') }}"
   class="bottom-nav-item {{ request()->routeIs('explore.*') ? 'active' : '' }}">
    <i class="bi bi-compass"></i>
    <span>Explore</span>
</a>
            {{-- REPORT --}}
            @auth

                <a href="{{ route('reports.create') }}"
                    class="bottom-nav-item {{ request()->routeIs('reports.create') ? 'active' : '' }}">

                    <i class="bi bi-plus-circle"></i>
                    <span>Report</span>

                </a>

            @else

                <a href="{{ route('login') }}" class="bottom-nav-item">

                    <i class="bi bi-plus-circle"></i>
                    <span>Report</span>

                </a>

            @endauth

            {{-- COMMUNITY --}}
<a href="{{ route('community.index') }}"
   class="bottom-nav-item {{ request()->routeIs('community.*') ? 'active' : '' }}">
    <i class="bi bi-people"></i>
    <span>Community</span>
</a>

            {{-- PROFILE / DASHBOARD --}}
            @auth

                <a href="{{ route('dashboard') }}"
                    class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-person"></i>
                    <span>Profile</span>

                </a>

            @else

                <a href="{{ route('login') }}" class="bottom-nav-item">

                    <i class="bi bi-person"></i>
                    <span>Sign In</span>

                </a>

            @endauth

        </nav>

    </div>

    {{-- ========================================== --}}
    {{-- SHARED SEARCH MODAL --}}
    {{-- ========================================== --}}

    <div class="modal fade" id="searchModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content neyba-modal">

                <div class="modal-header border-0">

                    <h5 class="modal-title">
                        Search NEYBA
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <form id="searchForm">

                        <div class="search-box">

                            <i class="bi bi-search"></i>

                            <input
                                type="search"
                                id="globalSearch"
                                class="form-control"
                                placeholder="Search locations, reports and services..."
                                autocomplete="off"
                                data-search-url="{{ route('search.suggestions') }}"
                                data-location-url="{{ route('location.store') }}"
                            >

                        </div>

                    </form>

                    <p class="search-hint" id="searchHint">
                        Discover locations, reports and local information.
                    </p>

                    <div id="searchResults"
                        class="search-results mt-3"
                        aria-live="polite">
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- ========================================== --}}
    {{-- SHARED ASK NEYBA CHAT MODAL --}}
    {{-- ========================================== --}}

    <div class="modal fade"
        id="askNeybaModal"
        tabindex="-1"
        aria-labelledby="askNeybaModalTitle"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-xl ask-modal-dialog">

            <div class="modal-content neyba-modal ask-chat-modal">

                <div class="modal-header ask-chat-header">

                    <div>

                        <h5 class="modal-title" id="askNeybaModalTitle">

                            <i class="bi bi-stars me-2 neyba-primary"></i>
                            Ask NEYBA

                        </h5>

                        <small class="text-muted">
                            Your local community assistant
                        </small>

                    </div>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>

                </div>

                <div class="modal-body ask-chat-body">

                    @auth

                        <div class="row g-0 ask-chat-layout">

                            {{-- CONVERSATION SIDEBAR --}}
                            <aside class="col-md-4 ask-chat-sidebar">

                                <button type="button"
                                    class="btn ask-new-chat-btn w-100"
                                    id="askNeybaNewChat">

                                    <i class="bi bi-plus-lg me-2"></i>
                                    New conversation

                                </button>

                                <div class="ask-history-heading">
                                    Recent conversations
                                </div>

                                <div id="askNeybaHistory"
                                    class="ask-history-list"
                                    aria-live="polite">

                                    <p class="small text-muted p-2">
                                        Your conversations will appear here.
                                    </p>

                                </div>

                            </aside>

                            {{-- CHAT AREA --}}
                            <section class="col-md-8 ask-chat-main">

                                <div id="askNeybaMessages"
                                    class="ask-messages"
                                    aria-live="polite">

                                    <div class="ask-welcome">

                                        <div class="ask-icon">
                                            <i class="bi bi-stars"></i>
                                        </div>

                                        <h5>
                                            Hello, {{ auth()->user()->name }}!
                                        </h5>

                                        <p>
                                            I'm NEYBA, your local community
                                            assistant. Ask me about your
                                            neighbourhood and available
                                            community reports.
                                        </p>

                                        <div class="ask-suggestions">

                                            <button type="button"
                                                class="ask-suggestion">
                                                What's happening in my area?
                                            </button>

                                            <button type="button"
                                                class="ask-suggestion">
                                                Are there any electricity reports?
                                            </button>

                                            <button type="button"
                                                class="ask-suggestion">
                                                Show me water supply reports.
                                            </button>

                                        </div>

                                    </div>

                                </div>

                                {{-- MESSAGE INPUT --}}
                                <div class="ask-chat-footer">

                                    <form id="askNeybaForm"
                                        data-ask-url="{{ route('ask-neyba.ask') }}"
                                        data-history-url="{{ route('ask-neyba.history') }}"
                                        data-show-url="{{ route('ask-neyba.conversations.show', ['conversation' => '__ID__']) }}"
                                        data-delete-url="{{ route('ask-neyba.conversations.destroy', ['conversation' => '__ID__']) }}">

                                        <div class="input-group ask-input-group">

                                            <input type="text"
                                                id="askNeybaInput"
                                                class="form-control"
                                                placeholder="Ask anything about your area..."
                                                maxlength="2000"
                                                autocomplete="off"
                                                required>

                                            <button class="btn neyba-send-btn"
                                                type="submit"
                                                id="askNeybaSend"
                                                aria-label="Send message">

                                                <i class="bi bi-send-fill"></i>

                                            </button>

                                        </div>

                                    </form>

                                    <div id="askNeybaStatus"
                                        class="small text-muted mt-2"
                                        aria-live="polite">

                                        Responses are based on information
                                        currently available in NEYBA.

                                    </div>

                                </div>

                            </section>

                        </div>

                    @else

                        {{-- GUEST MESSAGE --}}
                        <div class="ask-login-message text-center py-5">

                            <div class="ask-icon mx-auto">
                                <i class="bi bi-lock"></i>
                            </div>

                            <h5>Sign in to use Ask NEYBA</h5>

                            <p class="text-muted">
                                Sign in to start conversations and access
                                your personal conversation history.
                            </p>

                            <a href="{{ route('login') }}"
                                class="btn neyba-send-btn">

                                Sign in to continue

                            </a>

                        </div>

                    @endauth

                </div>

            </div>

        </div>

    </div>

    {{-- PAGE-SPECIFIC SCRIPTS --}}
    @stack('scripts')

</body>

</html>
