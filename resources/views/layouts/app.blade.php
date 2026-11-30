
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

                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand-icon">N</span>
                        <span>NEYBA</span>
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
                        <div class="dropdown">
                            <button class="header-icon-btn notification-trigger"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                                aria-label="Notifications">

                                <i class="bi bi-bell"></i>
                                <span class="notification-count" id="notificationCount">3</span>
                            </button>

                            <div class="dropdown-menu dropdown-menu-end notification-menu">

                                <div class="notification-heading">
                                    <strong>Notifications</strong>

                                    <button type="button" id="markAllRead">
                                        Mark all as read
                                    </button>
                                </div>

                                <div id="notificationList">

                                    <div class="notification-item unread">
                                        <span class="notification-symbol electricity">
                                            <i class="bi bi-lightning-charge-fill"></i>
                                        </span>

                                        <div>
                                            <strong>Electricity update</strong>
                                            <p>Power has been reported restored in Ikeja.</p>
                                            <small>15 minutes ago</small>
                                        </div>
                                    </div>

                                    <div class="notification-item unread">
                                        <span class="notification-symbol community">
                                            <i class="bi bi-people-fill"></i>
                                        </span>

                                        <div>
                                            <strong>Community confirmation</strong>
                                            <p>Your recent report received a confirmation.</p>
                                            <small>30 minutes ago</small>
                                        </div>
                                    </div>

                                    <div class="notification-item unread">
                                        <span class="notification-symbol update">
                                            <i class="bi bi-broadcast"></i>
                                        </span>

                                        <div>
                                            <strong>Local update</strong>
                                            <p>A new network report is available.</p>
                                            <small>1 hour ago</small>
                                        </div>
                                    </div>

                                </div>

                                <div class="notification-footer">
                                    <a href="#">View all notifications</a>
                                </div>

                            </div>
                        </div>

                        {{-- AUTHENTICATED USER PROFILE --}}
                        @auth

                            <div class="dropdown">

                                <button class="profile-trigger"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="User profile">

                                    <span class="user-avatar">
                                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                                    </span>

                                </button>

                                <div class="dropdown-menu dropdown-menu-end profile-menu">

                                    {{-- PROFILE HEADER --}}
                                    <div class="profile-menu-header">
                                        <strong>{{ auth()->user()->name }}</strong>
                                        <small>{{ auth()->user()->email }}</small>
                                    </div>

                                    {{-- DASHBOARD --}}
                                    <a class="dropdown-item"
                                        href="{{ route('dashboard') }}">
                                        <i class="bi bi-speedometer2"></i>
                                        Dashboard
                                    </a>

                                    <div class="dropdown-divider"></div>

                                    {{-- USER PROFILE --}}
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                                     <i class="bi bi-person"></i>
                                      My Profile
                                       </a>

                                    {{-- MY REPORTS --}}
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-file-earmark-text"></i>
                                        My Reports
                                    </a>

                                    {{-- SAVED LOCATIONS --}}
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-bookmark"></i>
                                        Saved Locations
                                    </a>

                                    {{-- ACCOUNT SETTINGS --}}
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-gear"></i>
                                        Account Settings
                                    </a>

                                    <div class="dropdown-divider"></div>

                                    {{-- SECURE LOGOUT --}}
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
            <a href="#"
                class="bottom-nav-item">

                <i class="bi bi-map"></i>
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

                <a href="{{ route('login') }}"
                    class="bottom-nav-item">

                    <i class="bi bi-plus-circle"></i>
                    <span>Report</span>

                </a>

            @endauth

            {{-- COMMUNITY --}}
            <a href="#"
                class="bottom-nav-item">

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

                <a href="{{ route('login') }}"
                    class="bottom-nav-item">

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
    {{-- SHARED ASK NEYBA MODAL --}}
    {{-- ========================================== --}}

    <div class="modal fade" id="askNeybaModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content neyba-modal">

                <div class="modal-header border-0">

                    <h5 class="modal-title">

                        <i class="bi bi-stars me-2 neyba-primary"></i>
                        Ask NEYBA

                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="ask-welcome">

                        <div class="ask-icon">
                            <i class="bi bi-stars"></i>
                        </div>

                        <h5>Your local assistant</h5>

                        <p>
                            Ask questions about locations, nearby services
                            and what's happening around you.
                        </p>

                    </div>

                    <form id="askNeybaForm">

                        <div class="input-group">

                            <input type="text"
                                id="askNeybaInput"
                                class="form-control"
                                placeholder="Ask anything about your area..."
                                required>

                            <button class="btn neyba-send-btn" type="submit">
                                <i class="bi bi-send-fill"></i>
                            </button>

                        </div>

                    </form>

                    <div id="askNeybaResponse"
                        class="ask-response d-none">

                        <strong>NEYBA</strong>

                        <p>
                            Thanks for your question! The intelligent assistant
                            will be connected to our local information system
                            in a future release.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- PAGE-SPECIFIC SCRIPTS --}}
    @stack('scripts')

</body>

</html>
