@extends('layouts.app')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 text-danger mb-4">500</div>
            <h2 class="mb-3">خطأ في الخادم</h2>
            <p class="text-muted mb-4">عذراً، حدث خطأ غير متوقع. يرجى المحاولة لاحقاً.</p>
            <a href="/" class="btn btn-primary px-5">العودة للرئيسية</a>
        </div>
    </div>
</div>
@endsection
