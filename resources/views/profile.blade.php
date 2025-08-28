@extends('layouts.app')

@section('content')
<div class="container profile-container">
    <h2>الملف الشخصي</h2>

    <div class="card shadow-sm p-4">
        <div class="text-center mb-3">
            <img src="{{ asset('images/4537019.png') }}"
                 alt="Profile Picture"
                 class="rounded-circle"
                 width="120" height="120">
        </div>

        <div class="profile-info">
            <p><strong>الاسم:</strong> {{ Auth::user()->name }}</p>
            <p><strong>البريد الإلكتروني:</strong> {{ Auth::user()->email }}</p>
            <p><strong>الهاتف:</strong> 0593272937</p>
            <p><strong>العمر:</strong> 20 عام</p>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">تعديل المعلومات</a>
        </div>
    </div>
</div>
@endsection
