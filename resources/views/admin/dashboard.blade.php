@extends('layouts.app')

@section('content')
<h2 class="text-center mb-4">لوحة تحكم الإدارة</h2>
<div class="row text-center">
  <div class="col-md-4 mb-3">
    <div class="card p-3 bg-light">
      <h5>عدد الطلبات</h5>
      <h3>{{ $ordersCount }}</h3>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card p-3 bg-light">
      <h5>عدد المستخدمين</h5>
      <h3>{{ $usersCount }}</h3>
    </div>
  </div>
  <div class="col-md-4 mb-3">
    <div class="card p-3 bg-light">
      <h5>عدد المنتجات</h5>
      <h3>{{ $productsCount }}</h3>
    </div>
  </div>
</div>
@endsection
