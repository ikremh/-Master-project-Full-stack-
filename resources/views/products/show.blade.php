{{-- resources/views/products/show.blade.php --}}

@extends('layouts.app')

@section('title', 'تفاصيل ' . $product->name)

@section('content')

<div class="container py-5">
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset($product->image_url) }}" class="card-img-top" alt="{{ $product->name }}" style="max-height: 450px; object-fit: cover; border-radius: 8px;">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-3 shadow-sm">
                <h1 class="display-6 fw-bold text-dark">{{ $product->name }}</h1>
                
                <div class="d-flex align-items-center mb-3">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star me-1" style="color: {{ $i <= $averageRating ? '#ffc107' : '#e4e5e9' }};"></i>
                    @endfor
                    <span class="text-muted ms-2">({{ $averageRating }}/5) بناءً على {{ $reviewCount }} تقييم</span>
                </div>
                
                <h2 class="text-primary fw-bold mb-4">
                    {{ number_format($product->price, 2) }} دينار
                    @if ($product->old_price)
                        <span class="text-muted small text-decoration-line-through me-2">{{ number_format($product->old_price, 2) }}</span>
                    @endif
                </h2>
                
                <p class="text-secondary mb-4">{{ $product->description }}</p>
                
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex align-items-center">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                        <i class="fas fa-cart-plus me-2"></i> أضف للسلة
                    </button>
                </form>
            </div>
        </div>
    </div>

    <hr class="my-5">

    <div class="p-4 bg-white rounded-3 shadow-sm">
        <h3 class="mb-4 fw-bold">آراء وتقييمات العملاء ({{ $reviewCount }})</h3>
        
        @forelse($reviews as $review)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-1 fw-bold text-dark">{{ $review->user->name ?? 'مستخدم غير معروف' }}</h6>
                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                </div>
                
                <div class="mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star" style="color: {{ $i <= $review->rating ? '#ffc107' : '#e4e5e9' }}; font-size: 0.9rem;"></i>
                    @endfor
                </div>
                
                <p class="small">{{ $review->comment }}</p>
            </div>
        @empty
            <div class="alert alert-warning text-center">
                لا توجد تقييمات لهذا المنتج حاليًا. كن أول من يقيّمه!
            </div>
        @endforelse
        
    </div>

</div>
@endsection