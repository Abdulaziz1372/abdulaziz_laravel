@extends('layouts.app')

@section('content')
    <div class="row justify-content-center" dir="rtl">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">تسجيل دخول الطالب</h4>
                </div>
                <div class="card-body text-end">
                    @if(session('error'))
                        <div class="alert alert-danger text-center">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('web.login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">الرقم الجامعي</label>
                            <input type="text" class="form-control text-end" id="username" name="Username" required placeholder="أدخل رقمك الجامعي">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">كلمة المرور</label>
                            <input type="password" class="form-control text-end" id="password" name="Password" required placeholder="أدخل كلمة المرور">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">دخول ومزامنة الجدول</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection