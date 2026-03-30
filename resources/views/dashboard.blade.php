@extends('layouts.app')

@section('content')
    <div class="row" dir="rtl">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-end w-100">أهلاً بك، {{ session('name') }}</h2>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">تسجيل الخروج</button>
                </form>
            </div>

            <div class="card shadow text-end">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">جدولك الدراسي</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 text-center" dir="rtl">
                        <thead class="table-light">
                            <tr>
                                <th>الرمز</th>
                                <th>المساق</th>
                                <th>المحاضر</th>
                                <th>اليوم</th>
                                <th>الوقت</th>
                                <th>القاعة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $courses = $schedules ?? []; @endphp
                            @forelse($courses as $course)
                                <tr>
                                    <td>{{ $course->course_code }}</td>
                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $course->lecturer }}</td>
                                    <td>{{ $course->day }}</td>
                                    <td>{{ $course->time }}</td>
                                    <td>{{ $course->hall }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">لا يوجد جدول مسجل لهذا الطالب حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
