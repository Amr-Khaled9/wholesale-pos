@extends('layouts.admin')

@section('title', 'إضافة فئة')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">الفئات / إضافة</span>
            <h1>إضافة فئة</h1>
            <p class="muted">أدخل اسمًا قصيرًا وواضحًا للفئة الجديدة.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                @include('admin.categories._form', ['submitLabel' => 'حفظ الفئة'])
            </form>
        </div>
    </div>
@endsection
