{{-- resources/views/dashboard/index.blade.php --}}

@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('styles')
<style>
    .dashboard-sidebar {
        background-color: #343a40; 
        color: white;
        min-height: 80vh;
        border-radius: 8px;
    }
    .sidebar-link {
        color: #adb5bd; 
        padding: 12px 15px;
        display: block;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    .sidebar-link:hover, .sidebar-link.active {
        background-color: #495057; 
        color: white;
        border-radius: 5px;
    }
    .status-badge-pending { background-color: #ffc107; color: #343a40; }
    .status-badge-completed { background-color: #28a745; color: white; }
    .status-badge-cancelled { background-color: #dc3545; color: white; }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        
        {{-- الشريط الجانبي (Sidebar) --}}
        <div class="col-lg-3 mb-4">
            <div class="dashboard-sidebar shadow-sm p-3">
                <h5 class="text-primary border-bottom pb-3 mb-3">
                    <i class="fas fa-cog me-2"></i> خيارات الحساب
                </h5>
                <nav class="nav flex-column">
                    <a class="sidebar-link active" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> نظرة عامة</a>
                    <a class="sidebar-link" href="#"><i class="fas fa-user-edit me-2"></i> تعديل الملف الشخصي</a>
                    <a class="sidebar-link" href="#"><i class="fas fa-lock me-2"></i> تغيير كلمة المرور</a>
                    <form method="POST" action="#">
                        @csrf
                        <button type="submit" class="sidebar-link w-100 text-end btn btn-link text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                        </button>
                    </form>
                </nav>
            </div>
        </div>

        {{-- المحتوى الرئيسي وقائمة الطلبات --}}
        <div class="col-lg-9">
            <h2 class="mb-4 fw-bold text-dark">أهلاً بك، {{ auth()->user()->name ?? 'زائر' }}!</h2>
            
            <div class="card shadow-sm p-4 border-0">
                <h4 class="mb-4"><i class="fas fa-file-invoice me-2 text-primary"></i> سجل طلباتك</h4>
                
                @if ($orders->isEmpty())
                    <div class="alert alert-info text-center">
                        لم تقم بتقديم أي طلبات حتى الآن.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th># الطلب</th>
                                    <th>التاريخ</th>
                                    <th>الإجمالي</th>
                                    <th>المنتجات</th>
                                    <th>الحالة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                        <td class="fw-bold">{{ number_format($order->total_amount, 2) }} د</td>
                                        <td>{{ $order->items_count }} منتج</td>
                                        <td>
                                            <span class="badge status-badge-{{ strtolower($order->status) }} py-2 px-3">{{ $order->status }}</span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-info">عرض التفاصيل</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection