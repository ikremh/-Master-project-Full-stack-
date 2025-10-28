@extends('layouts.app') 

@section('content')
<div class="container" style="padding: 40px 5%;">
    <h2 style="color: #004d40;">طلباتي</h2>

    <div class="orders-table-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        
        <table style="width: 100%; border-collapse: collapse; text-align: right;">
            <thead>
                <tr style="background-color: #f0f0f0;">
                    <th style="padding: 12px; border: 1px solid #ddd;">رقم الطلب</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">تاريخ الطلب</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">الإجمالي</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">الحالة</th>
                    <th style="padding: 12px; border: 1px solid #ddd;">الإجراء</th>
                </tr>
            </thead>
            <tbody>
                {{-- يجب تكرار هذا الجزء لكل طلب باستخدام حلقة Blade @foreach --}}
                @foreach ($orders as $order)
                <tr>
                    <td style="padding: 12px; border: 1px solid #ddd;">#{{ $order->id }}</td>
                    <td style="padding: 12px; border: 1px solid #ddd;">{{ $order->order_date->format('Y-m-d') }}</td>
                    <td style="padding: 12px; border: 1px solid #ddd;">{{ number_format($order->total_amount, 2) }} ر.س</td>
                    <td style="padding: 12px; border: 1px solid #ddd; color: {{ $order->status === 'مكتمل' ? 'green' : ($order->status === 'قيد التنفيذ' ? 'blue' : 'orange') }};">
                        {{ $order->status }}
                    </td>
                    <td style="padding: 12px; border: 1px solid #ddd;">
                        <a href="{{ route('user.order.show', $order->id) }}" style="color: #ff9800; text-decoration: none; font-weight: bold;">عرض التفاصيل</a>
                    </td>
                </tr>
                @endforeach
                {{-- نهاية حلقة التكرار --}}
            </tbody>
        </table>
        
        @if ($orders->isEmpty())
            <p style="text-align: center; margin-top: 20px;">لم تقم بتقديم أي طلبات حتى الآن.</p>
        @endif

    </div>
</div>
@endsection