@extends('layouts.app')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <h2 class="mb-4">Dayra Space</h2>
            <h5 class="mb-4 text-primary">نقدر رأيك جداً! ⭐</h5>

            <form action="{{ route('feedback.store', $fbToken->token) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label d-block">التقييم العام للمكان</label>
                    <div class="star-rating fs-2">
                        @for($i=5; $i>=1; $i--)
                            <input type="radio" name="rating_overall" value="{{ $i }}" id="star{{ $i }}" required>
                            <label for="star{{ $i }}"><i class="bi bi-star"></i></label>
                        @endfor
                    </div>
                </div>

                <div class="row g-3 mb-4 text-start">
                    <div class="col-6">
                        <label class="form-label small">النظافة</label>
                        <select name="rating_cleanliness" class="form-select">
                            <option value="">اختر...</option>
                            @for($i=5; $i>=1; $i--) <option value="{{ $i }}">{{ $i }} نجوم</option> @endfor
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">الموظفين</label>
                        <select name="rating_staff" class="form-select">
                            <option value="">اختر...</option>
                            @for($i=5; $i>=1; $i--) <option value="{{ $i }}">{{ $i }} نجوم</option> @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label small">تعليقك (اختياري)</label>
                    <textarea name="comment" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-check mb-4 text-start">
                    <input class="form-check-input" type="checkbox" name="wants_contact" value="1" id="wants_contact">
                    <label class="form-check-label ms-2" for="wants_contact">
                        أرغب في التواصل معي بخصوص رأيي
                    </label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">إرسال التقييم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        color: #ddd;
        cursor: pointer;
        padding: 0 5px;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #F2B24A;
    }
    .star-rating input:checked ~ label i::before {
        content: "\F586"; /* bi-star-fill */
    }
</style>
@endsection
