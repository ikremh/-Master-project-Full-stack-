@extends('layouts.app')

@section('title', 'قسم المنتجات')

@section('styles')
<style>
    .productCard {
        background: #fff; border: 1px solid #dee2e6; border-radius: 10px; padding: 15px; text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); transition: all 0.3s ease; height: 100%;
    }
    .productCard:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); }
    .productCard img {
        width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;
    }
    .newPrice { color: var(--primary-color); font-size: 1.4rem; font-weight: 700; margin-left: 8px; }
    .oldPrice { text-decoration: line-through; color: #6c757d; font-size: 0.9rem; }
    .productsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <header class="text-center mb-5">
        <h1 class="fw-bold text-dark">كتالوج المنتجات</h1>
        <p class="text-secondary fs-5">تصفح مجموعتنا الكاملة من مواد البناء عالية الجودة.</p>
    </header>

    <div id="productsList" class="productsGrid">

        @foreach ($products as $product)
            <div class="productCard">
                
                <a href="{{ route('products.show', $product->id) }}">
                    <img src="{{ asset($product->image_url) }}" alt="{{ $product->name }}" class="img-fluid">
                </a>
                
                <h5 class="card-title text-primary">{{ $product->name }}</h5>
                <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 50) ?? 'لا يوجد وصف.' }}</p>
                
                <p class="mb-3">
                    @if ($product->old_price)
                        <span class="oldPrice">{{ number_format($product->old_price, 2) }}د</span>
                    @endif
                    <span class="newPrice">{{ number_format($product->price, 2) }}د</span>
                </p>
                
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-cart-plus me-2"></i> أضف للسلة
                    </button>
                </form>
            </div>
        @endforeach

    </div>
</div>
@endsection