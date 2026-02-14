@extends('layouts.app')

@push('styles')
<style>
    .hero {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-top: -24px;
    }
    .feature-card {
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .feature-card:hover {
        transform: translateY(-5px);
    }
</style>
@endpush

@section('content')
</div> <!-- Close container from layout to have full-width hero -->

<section class="hero text-center">
    <div>
        <h1 class="display-3 fw-bold">Dayra Space</h1>
        <p class="lead mb-4">مساحة العمل المشتركة المثالية في قلب القاهرة</p>
        <a href="{{ route('booking.form') }}" class="btn btn-primary btn-lg rounded-pill px-5">احجز الآن</a>
    </div>
</section>

<div class="container mt-5">
    <section class="mb-5">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="card h-100 feature-card p-3">
                    <div class="display-5 mb-2">⚡</div>
                    <h5>واي فاي سريع</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card h-100 feature-card p-3">
                    <div class="display-5 mb-2">🧘</div>
                    <h5>أجواء هادئة</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card h-100 feature-card p-3">
                    <div class="display-5 mb-2">☕</div>
                    <h5>مشروبات ومأكولات</h5>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card h-100 feature-card p-3">
                    <div class="display-5 mb-2">🤝</div>
                    <h5>غرف اجتماعات</h5>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5" id="rooms">
        <h2 class="text-center mb-4">غرفنا</h2>
        <div class="row g-4">
            @foreach($rooms as $room)
            <div class="col-md-3">
                <div class="card h-100 feature-card">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-primary">{{ $room->name }}</h5>
                        <p class="card-text text-muted">{{ $room->description }}</p>
                        <ul class="list-unstyled mb-4 mt-auto">
                            <li><strong>السعة:</strong> {{ $room->capacity_soft }} - {{ $room->capacity_hard }} أفراد</li>
                            <li><strong>السعر:</strong> {{ number_format($room->price_per_hour, 0) }} ج.م/ساعة</li>
                        </ul>
                        <a href="{{ route('booking.form', ['room' => $room->id]) }}" class="btn btn-accent w-100">احجز هذه الغرفة</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="mb-5 py-5 bg-light rounded shadow-sm text-center" id="location">
        <h2 class="mb-4">موقعنا</h2>
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="fs-5">شارع المعز، القاهرة، مصر</p>
                <p>هاتف: 01012345678</p>
                <p>بريد: info@dayraspace.com</p>
            </div>
            <div class="col-md-6">
                <!-- Google Maps Embed Placeholder -->
                <div class="bg-secondary text-white rounded p-5">خريطة جوجل هنا</div>
            </div>
        </div>
    </section>

    <footer class="mt-5 pt-5 pb-4 border-top text-center">
        <div class="mb-3">
            <a href="#" class="text-dark me-3">Facebook</a>
            <a href="#" class="text-dark me-3">Instagram</a>
            <a href="#" class="text-dark">WhatsApp</a>
        </div>
        <p class="text-muted small">&copy; {{ date('Y') }} Dayra Space. جميع الحقوق محفوظة.</p>
    </footer>
</div>

<div class="container"> <!-- Re-open container to match layout end -->
@endsection
