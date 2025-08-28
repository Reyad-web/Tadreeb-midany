@extends('layouts.app')

@section('content')
<div class="container profile-container">
    <div class="card shadow-sm p-4 text-center" style="max-width: 450px; margin: 50px auto;">

        <!-- صورة البروفايل -->
        <div class="mb-4">
            <img src="{{ asset('images/4537019.png') }}" alt="Profile Picture" class="rounded-circle" width="120" height="120">
        </div>
<br>
        <!-- رسالة النجاح إذا موجودة -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- فورم تعديل البيانات -->
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf

            <div class="mb-3 text-start">
                <label for="name" class="form-label"><strong>الاسم:</strong></label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" class="form-control">
            </div>
<br>
            <div class="mb-3 text-start">
                <label for="email" class="form-label"><strong>البريد الإلكتروني:</strong></label>
                <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control">
            </div>
<br>
            <button type="submit" class="btn btn-primary w-100">حفظ التعديل</button>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .profile-container {
        margin-top: 50px;
    }

    .profile-container .card {
        padding: 2rem;
        border-radius: 12px;
    }

    .profile-container .form-label {
        font-weight: bold;
    }

    .profile-container .btn-primary {
        background-color: #00796b;
        border-color: #00796b;
        font-size: 1rem;
        padding: 0.5rem 0;
    }

    .profile-container .btn-primary:hover {
        background-color: #00695c;
        border-color: #00695c;
    }
</style>
@endpush
