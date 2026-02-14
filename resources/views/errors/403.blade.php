@extends('layouts.app')

@section('content')
<div class="row justify-content-center pt-5">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm p-5">
            <div class="display-1 text-danger mb-4">403</div>
            <h2 class="mb-3">غير مصرح</h2>
            <p class="text-muted mb-4">عذراً، ليس لديك صلاحية الوصول لهذه الصفحة.</p>
            <a href="/" class="btn btn-primary px-5">العودة للرئيسية</a>
        </div>
    </div>
</div>
@endsection
