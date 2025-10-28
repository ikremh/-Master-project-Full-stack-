@extends('layouts.app')

@section('title', 'سلة المشتريات')

@section('styles')
<style>
    .cart-item-card { 
        background: #fff; 
        border-radius: 8px; 
        box-shadow: 0 2px 8px rgba(0,0,0,.05); 
        margin-bottom: 20px;
        padding: 15px;
    }
    .cart-item-card img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
    .checkout-summary { 
        background: #eaf3ff; 
        padding: 25px; 
        border-radius: 8px; 
        border-left: 5px solid var(--primary-color);
    }
    .quantity-input { width: 70px; text-align: center; }
</style>
@endsection

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-dark"><i class="fas fa-shopping-cart me-3 text-primary"></i> سلة المشتريات</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    @if(empty($cart))
        <div class="alert alert-info text-center p-4 shadow-sm">
            <h4 class="alert-heading">سلتك فارغة!</h4>
            <p>لا تفوت فرصة الحصول على أفضل المواد.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">البدء بالتسوق</a>
        </div>
    @else
        <div class="row">
            <div class="col-lg-8">
                
                @php $total = 0; @endphp
                
                @foreach($cart as $id => $details)
                    @php $subtotal = $details['price'] * $details['quantity']; $total += $subtotal; @endphp

                    <div class="cart-item-card d-flex align-items-center justify-content-between">
                        
                        {{-- تفاصيل المنتج --}}
                        <a href="{{ route('products.show', $id) }}" class="d-flex align-items-center text-decoration-none text-dark flex-grow-1">
                            <img src="{{ asset($details['image_url']) }}" alt="{{ $details['name'] }}" class="me-3">
                            <div>
                                <h6 class="mb-0 text-primary">{{ $details['name'] }}</h6>
                                <p class="text-muted small mb-0">السعر: {{ number_format($details['price'], 2) }} د</p>
                            </div>
                        </a>
                        
                        {{-- تعديل الكمية --}}
                        <div class="mx-4 text-center">
                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" 
                                    name="quantity" 
                                    value="{{ $details['quantity'] }}" 
                                    min="1" 
                                    class="form-control form-control-sm quantity-input me-2" 
                                    onchange="this.form.submit()">
                            </form>
                        </div>

                        {{-- الإجمالي والحذف --}}
                        <div class="text-end d-flex align-items-center">
                            <strong class="me-4 text-dark">{{ number_format($subtotal, 2) }} د</strong>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm rounded-circle" title="حذف">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ملخص الطلب --}}
            <div class="col-lg-4">
                <div class="checkout-summary shadow-sm">
                    <h4 class="mb-3 text-dark">ملخص الطلب</h4>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>المجموع الفرعي:</span>
                        <strong>{{ number_format($total, 2) }} د</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-4 pb-2 border-bottom">
                        <span>تكلفة الشحن:</span>
                        <strong class="text-success">مجاني</strong>
                    </div>
                    <div class="d-flex justify-content-between h4 text-primary">
                        <span>المجموع الكلي:</span>
                        <strong>{{ number_format($total, 2) }} د</strong>
                    </div>
                    
                    <a href="{{ route('checkout.show') }}" class="btn btn-success w-100 mt-4 py-2 fw-bold">إتمام الطلب <i class="fas fa-chevron-left ms-2"></i></a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">مواصلة التسوق</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection