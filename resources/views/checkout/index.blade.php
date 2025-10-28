{{-- resources/views/checkout/index.blade.php --}}

@extends('layouts.app')

@section('title', 'إتمام الطلب')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-primary"><i class="fas fa-credit-card me-2"></i> إتمام الطلب</h2>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <div class="row">
        
        {{-- 1. نموذج معلومات العميل --}}
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm p-4 border-0">
                <h4 class="card-title mb-4">1. معلومات الشحن والدفع</h4>
                {{-- تم تعديل الـ action هنا ليربط بمسار POST الصحيح --}}
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">الاسم الكامل</label><input type="text" class="form-control" name="name" required></div>
                        <div class="col-md-6"><label class="form-label">رقم الهاتف</label><input type="tel" class="form-control" name="phone" required></div>
                        <div class="col-12"><label class="form-label">البريد الإلكتروني</label><input type="email" class="form-control" name="email" required></div>
                        <div class="col-12"><label class="form-label">العنوان التفصيلي (المنطقة/الشارع)</label><input type="text" class="form-control" name="address" required></div>
                        
                        <div class="col-12 mt-4">
                            <h5 class="mb-3">طريقة الدفع</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash" checked>
                                <label class="form-check-label" for="cash">الدفع عند الاستلام (Cash On Delivery)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="online" value="online" disabled>
                                <label class="form-check-label" for="online">بطاقة ائتمانية (قريباً)</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-5">
                        <i class="fas fa-check-circle me-2"></i> تأكيد وإرسال الطلب
                    </button>
                </form>
            </div>
        </div>

        {{-- 2. ملخص الطلب --}}
        <div class="col-lg-5">
            <div class="card shadow-sm p-4 border-0 bg-white">
                <h4 class="card-title mb-4">2. ملخص طلبك</h4>
                
                @foreach ($cart as $item)
                    <div class="d-flex justify-content-between border-bottom py-2 small">
                        <span>{{ $item['name'] }} ({{ $item['quantity'] }})</span>
                        <span class="fw-bold">{{ number_format($item['price'] * $item['quantity'], 2) }} د</span>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-3">
                    <span>المجموع الفرعي:</span>
                    <span class="fw-bold">{{ number_format($total, 2) }} د</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
                    <span>تكلفة الشحن:</span>
                    <span class="text-success fw-bold">مجاني</span>
                </div>
                
                <div class="d-flex justify-content-between mt-3 text-primary h4">
                    <span>الإجمالي الكلي:</span>
                    <span class="fw-bold">{{ number_format($total, 2) }} د</span>
                </div>
            </div>
            <a href="{{ route('cart.show') }}" class="btn btn-outline-secondary w-100 mt-3">تعديل السلة</a>
        </div>
    </div>
</div>
@endsection