<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dayra POS | @yield('title', 'الرئيسية')</title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">

    <style>
        body {
            padding-top: 56px; /* Space for fixed navbar */
            padding-bottom: 40px; /* Space for fixed bottom bar */
        }
        #sidebar {
            width: 220px;
            position: fixed;
            top: 56px;
            bottom: 40px;
            right: 0;
            background: var(--dark);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }
        #main-content {
            margin-right: 220px;
            padding: 20px;
        }
        .nav-link-pos {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .nav-link-pos:hover, .nav-link-pos.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .room-status-dot {
            height: 10px;
            width: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-left: 10px;
        }
        .dot-available { background-color: #198754; }
        .dot-at-capacity { background-color: #dc3545; }
        .dot-has-sessions { background-color: #ffc107; }
        .dot-maintenance { background-color: #6c757d; }
        .dot-needs-cleaning { background-color: #0dcaf0; }

        #bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 0.85rem;
            z-index: 1000;
        }
        @media (max-width: 768px) {
            #sidebar {
                display: none;
            }
            #main-content {
                margin-right: 0;
            }
            #bottom-bar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand navbar-dark bg-dark fixed-top">
        <div class="container-fluid px-3">
            <a class="navbar-brand fw-bold" href="{{ route('pos.dashboard') }}">Dayra POS</a>

            <div class="navbar-nav mx-auto text-light">
                <span class="navbar-text me-3">
                    <i class="bi bi-person"></i> {{ auth()->user()->name }}
                </span>
                @php $shift = auth()->user()->currentShift(); @endphp
                @if($shift)
                    <span class="badge bg-success" id="shift-timer-badge">
                        شفت مفتوح منذ <span id="shift-duration-timer">00:00:00</span>
                    </span>
                @else
                    <span class="badge bg-danger">لا يوجد شفت مفتوح</span>
                @endif
            </div>

            <div class="navbar-nav">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">خروج</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar">
        <div class="py-2">
            <a href="{{ route('pos.dashboard') }}" class="nav-link-pos {{ request()->routeIs('pos.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door me-2"></i> الرئيسية
            </a>
            <a href="#" class="nav-link-pos" id="shortcut-search">
                <i class="bi bi-search me-2"></i> بحث عميل (F1)
            </a>
            <a href="{{ route('pos.bookings') }}" class="nav-link-pos {{ request()->routeIs('pos.bookings') ? 'active' : '' }}">
                <i class="bi bi-calendar-event me-2"></i> الحجوزات
            </a>
            <a href="{{ route('pos.dashboard') }}" class="nav-link-pos" id="shortcut-new-session">
                <i class="bi bi-plus-circle me-2"></i> جلسة جديدة (F2)
            </a>
            <a href="#" class="nav-link-pos">
                <i class="bi bi-list-ul me-2"></i> الجلسات المفتوحة
            </a>
            <a href="#" class="nav-link-pos">
                <i class="bi bi-cash-coin me-2"></i> الشفت
            </a>
        </div>

        <div class="px-3 py-3 border-top border-secondary mt-2">
            <h6 class="text-uppercase small text-muted mb-3">حالة الغرف</h6>
            @php $rooms = \App\Models\Room::active()->orderBy('sort_order')->get(); @endphp
            @foreach($rooms as $room)
                <div class="mb-2 small">
                    <span class="room-status-dot dot-{{ $room->status === 'maintenance' ? 'maintenance' : ($room->cleaning_status === 'needs_cleaning' ? 'needs-cleaning' : 'available') }}"></span>
                    {{ $room->name }}
                </div>
            @endforeach
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content">
        @include('layouts.flash')
        @yield('pos_content')
    </div>

    <!-- Bottom Bar -->
    <div id="bottom-bar" class="text-muted">
        <div class="me-4"><kbd>F1</kbd> بحث</div>
        <div class="me-4"><kbd>F2</kbd> جلسة جديدة</div>
        <div class="me-4"><kbd>F3</kbd> منتجات</div>
        <div class="me-4"><kbd>F5</kbd> تحديث</div>
        <div><kbd>ESC</kbd> إغلاق</div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                e.preventDefault();
                // Logic to close modals or active panels
            }
            if (e.key === 'F1') {
                e.preventDefault();
                const searchInput = document.getElementById('pos-search-input');
                if (searchInput) searchInput.focus();
            }
            if (e.key === 'F2') {
                e.preventDefault();
                window.location.href = "{{ route('pos.dashboard') }}"; // Update to new session route later
            }
            if (e.key === 'F5') {
                // Default F5 behavior is refresh, which we want
            }
        });

        // Shift Duration Timer
        @if($shift)
            const shiftStart = new Date("{{ $shift->opened_at->toIso8601String() }}").getTime();
            function updateShiftTimer() {
                const now = new Date().getTime();
                const diff = now - shiftStart;

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                document.getElementById('shift-duration-timer').innerHTML =
                    (hours < 10 ? "0" + hours : hours) + ":" +
                    (minutes < 10 ? "0" + minutes : minutes) + ":" +
                    (seconds < 10 ? "0" + seconds : seconds);
            }
            setInterval(updateShiftTimer, 1000);
            updateShiftTimer();
        @endif

        // Dynamic Tab Title
        function updateTabTitle() {
            const sessionsCount = "{{ $openSessions->count() ?? 0 }}";
            document.title = `Dayra POS | ${sessionsCount} جلسات`;
        }
        updateTabTitle();
    </script>
    @stack('scripts')
</body>
</html>
