{{-- resources/views/layouts/navbar.blade.php --}}

@php
    // جلب عدد المنتجات في السلة لعرض العداد (Badge)
    $cartCount = count(session()->get('cart', []));
@endphp

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
            <i class="fas fa-building me-2"></i> الشرق لمواد البناء
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="تبديل التنقل">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home me-1"></i> الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}"><i class="fas fa-box-open me-1"></i> المنتجات</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-info-circle me-1"></i> من نحن</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-headset me-1"></i> اتصل بنا</a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center">
                {{-- زر السلة --}}
                <a href="{{ route('cart.show') }}" class="btn btn-outline-primary me-3 cart-icon-btn">
                    <i class="fas fa-shopping-cart"></i>
                    @if ($cartCount > 0)
                        <span class="cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>
                
                {{-- زر تسجيل الدخول/الحساب (يفترض وجود نظام توثيق) --}}
                <a href="#" class="btn btn-primary">
                    <i class="fas fa-user-circle me-1"></i> حسابي
                </a>
            </div>
        </div>
    </div>
</nav>