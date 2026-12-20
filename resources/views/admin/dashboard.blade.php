@extends('layouts.admin')

@section('title', 'لوحة الإدارة')

@section('content')
    <section class="dashboard-hero">
        <div class="dashboard-hero-content">
            <span class="eyebrow">مساحة الإدارة</span>
            <h1>مرحبًا، {{ auth()->user()->name }}</h1>
            <p class="muted">أدر بيانات المتجر بسهولة من مكان واحد.</p>
            <a class="button button-primary" href="{{ route('admin.categories.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H10v6H4zM14 4h4.5A1.5 1.5 0 0 1 20 5.5V10h-6zM4 14h6v6H5.5A1.5 1.5 0 0 1 4 18.5zM14 14h6v4.5a1.5 1.5 0 0 1-1.5 1.5H14z"/>
                </svg>
                إدارة الفئات
            </a>
        </div>
    </section>
@endsection
