@extends('layouts.app') 
{{-- افترض أن لديك ملف تنسيق رئيسي (Layout) باسم app.blade.php --}}

@section('content')
<div class="container" style="max-width: 500px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    
    <h2 style="text-align: center; color: #004d40; margin-bottom: 25px;">تسجيل الدخول إلى الشرق الأوسط لمواد البناء</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        {{-- حقل البريد الإلكتروني --}}
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">البريد الإلكتروني:</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            {{-- عرض رسائل الخطأ الخاصة بـ Laravel --}}
            @error('email')
                <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>

        {{-- حقل كلمة المرور --}}
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="password" style="display: block; margin-bottom: 5px; font-weight: bold;">كلمة المرور:</label>
            <input id="password" type="password" name="password" required 
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
            @error('password')
                <span class="text-danger" style="color: red; font-size: 0.9em;">{{ $message }}</span>
            @enderror
        </div>

        {{-- زر تسجيل الدخول --}}
        <button type="submit" 
                style="width: 100%; background-color: #ff9800; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 1.1em; transition: background-color 0.3s;">
            تسجيل الدخول
        </button>
    </form>
    
    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('password.request') }}" style="color: #004d40; text-decoration: none;">هل نسيت كلمة المرور؟</a>
        <br>
        <p style="margin-top: 10px;">ليس لديك حساب؟ <a href="{{ route('register') }}" style="color: #ff9800; text-decoration: none; font-weight: bold;">إنشاء حساب جديد</a></p>
    </div>
</div>
@endsection