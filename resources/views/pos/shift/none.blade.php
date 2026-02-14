@extends('layouts.pos')

@section('title', 'فتح الشفت')

@section('pos_content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 text-danger mb-4">
                <i class="bi bi-door-closed"></i>
            </div>
            <h2 class="mb-4">لا يوجد شفت مفتوح</h2>
            <p class="text-muted mb-4">يجب فتح شفت جديد للتمكن من القيام بعمليات البيع وتسجيل الجلسات.</p>
            <form action="{{ route('pos.shift.open') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg px-5 pos-btn">فتح شفت جديد الآن</button>
            </form>
        </div>
    </div>
</div>
@endsection
