@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 500px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    
    <h2 style="text-align: center; color: #004d40; margin-bottom: 25px;">إنشاء حساب جديد</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- حقل الاسم --}}
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">الاسم الكامل:</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            @error('name')
                <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>

        {{-- حقل البريد الإلكتروني --}}
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">البريد الإلكتروني:</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            @error('email')
                <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>

        {{-- حقل كلمة المرور --}}
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="password" style="display: block; margin-bottom: 5px; font-weight: bold;">كلمة المرور:</label>
            <input id="password" type="password" name="password" required 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            @error('password')
                <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>

        {{-- حقل تأكيد كلمة المرور --}}
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="password-confirm" style="display: block; margin-bottom: 5px; font-weight: bold;">تأكيد كلمة المرور:</label>
            <input id="password-confirm" type="password" name="password_confirmation" required 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        {{-- زر إنشاء الحساب --}}
        <button type="submit" 
                style="width: 100%; background-color: #004d40; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 1.1em; transition: background-color 0.3s;">
            إنشاء الحساب
        </button>
    </form>

    <p style="text-align: center; margin-top: 20px;">هل لديك حساب بالفعل؟ <a href="{{ route('login') }}" style="color: #ff9800; text-decoration: none; font-weight: bold;">تسجيل الدخول</a></p>
</div>
@endsection