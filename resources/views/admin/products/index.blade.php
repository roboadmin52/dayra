@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>إدارة المنتجات</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">إضافة منتج جديد</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">التصنيف</label>
                <select name="category_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">تصفية</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الترتيب</th>
                    <th>الاسم</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th>المخزون</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr class="{{ $product->trashed() ? 'table-light text-muted' : '' }}">
                        <td>{{ $product->sort_order }}</td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name ?? '---' }}</td>
                        <td>{{ number_format($product->price, 2) }} ج.م</td>
                        <td>
                            @if($product->stock <= $product->low_stock_threshold)
                                <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> {{ $product->stock }}</span>
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>
                        <td>
                            @if($product->is_active) <span class="badge bg-success">نشط</span>
                            @else <span class="badge bg-secondary">غير نشط</span> @endif
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-dark">تعديل</a>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal" data-id="{{ $product->id }}" data-name="{{ $product->name }}">مخزون</button>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#wasteModal" data-id="{{ $product->id }}" data-name="{{ $product->name }}">هالك</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modals for stock adjustment and waste will be added next -->
@endsection
