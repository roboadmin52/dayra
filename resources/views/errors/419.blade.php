@extends('layouts.app')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 text-warning mb-4">419</div>
            <h2 class="mb-3">انتهت صلاحية الجلسة</h2>
            <p class="text-muted mb-4">يرجى تحديث الصفحة وإعادة المحاولة.</p>
            <a href="{{ url()->current() }}" class="btn btn-primary px-5">تحديث الصفحة</a>
        </div>
    </div>
</div>
@endsection
