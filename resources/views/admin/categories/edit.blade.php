@extends('layouts.admin')

@section('title', 'تعديل فئة')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">الفئات / تعديل</span>
            <h1>تعديل فئة</h1>
            <p class="muted">حدّث اسم الفئة ثم احفظ التغييرات.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.categories._form', ['submitLabel' => 'حفظ التغييرات'])
            </form>
        </div>
    </div>
@endsection
