{{-- resources/views/home.blade.php --}}

@extends('layouts.app')

@section('title', 'الصفحة الرئيسية - الشرق لمواد البناء')

@section('content')




<div class="container">
    
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center hero-section">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold text-primary">مرحباً بكم في الشرق لمواد البناء</h1>
            <p class="col-md-8 fs-4 mx-auto text-secondary">جودة، ثقة، وإنجاز. كل ما تحتاجه لمشروعك بين يديك، من الألف إلى الياء.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">
                <i class="fas fa-store me-2"></i> تصفح المنتجات الآن
            </a>
        </div>
    </div>

    <div class="row text-center mb-5">
        <div class="col-lg-4 mb-4">
            <div class="p-4 bg-white rounded-3 shadow-sm border-start border-4 border-primary">
                <i class="fas fa-truck-fast fa-3x text-primary mb-3"></i>
                <h2 class="h5">توصيل سريع</h2>
                <p class="text-muted">نضمن وصول موادك في أسرع وقت ممكن لأي موقع.</p>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="p-4 bg-white rounded-3 shadow-sm border-start border-4 border-success">
                <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                <h2 class="h5">ضمان الجودة</h2>
                <p class="text-muted">جميع منتجاتنا معتمدة بأعلى معايير الجودة العالمية.</p>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="p-4 bg-white rounded-3 shadow-sm border-start border-4 border-warning">
                <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                <h2 class="h5">أسعار تنافسية</h2>
                <p class="text-muted">أفضل الأسعار مقابل أعلى جودة في السوق المحلي.</p>
            </div>
        </div>
    </div>

    <h2 class="text-center mb-4 fw-bold text-dark">منتجات مميزة <i class="fas fa-star text-warning ms-2"></i></h2>
    
    {{-- يمكنك هنا تضمين جزء من كود products.index لعرض 3 منتجات فقط كمثال --}}
    <div class="alert alert-info text-center">
        لإظهار المنتجات المميزة هنا، يجب عليك جلبها من قاعدة البيانات في متحكم الصفحة الرئيسية.
    </div>
    
</div>
@endsection