@extends('layouts.admin')

@section('title', 'الفئات')

@section('content')
    <div class="page-heading">
        <div>
            <span class="eyebrow">الكتالوج</span>
            <h1>الفئات</h1>
            <p class="muted">نظّم فئات المنتجات وأبقِ أسماءها واضحة.</p>
        </div>
        <a class="button button-primary" href="{{ route('admin.categories.create') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            إضافة فئة
        </a>
    </div>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col">اسم الفئة</th>
                        <th scope="col">تاريخ الإضافة</th>
                        <th scope="col">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>
                                <span class="category-name">
                                    <span class="category-dot" aria-hidden="true"></span>
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td><span class="date-label">{{ $category->created_at->format('d/m/Y') }}</span></td>
                            <td>
                                <a class="edit-link" href="{{ route('admin.categories.edit', $category) }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="m14 5 5 5M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2z"/>
                                    </svg>
                                    تعديل
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state" colspan="3">
                                <span class="empty-icon" aria-hidden="true">＋</span>
                                <strong>لسه مفيش فئات</strong>
                                أضف أول فئة علشان تبدأ تنظيم المنتجات.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="pagination">
                {{ $categories->links() }}
            </div>
        @endif
    </section>
@endsection
