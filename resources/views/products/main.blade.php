@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">منتجات الشرق الأوسط لمواد البناء</h2>

    <div class="row">
        @forelse ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height:250px;object-fit:cover;">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted">{{ $product->category }}</p>
                    <p class="fw-bold">{{ $product->price }} د.أ</p>
                    <p>{{ $product->description }}</p>
                    <button class="btn btn-primary">إضافة إلى السلة</button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <h4>🚫 لا توجد منتجات متاحة حالياً</h4>
        </div>
        @endforelse
    </div>
</div>
@endsection
