@extends('layout.admin')
@section('page_title')
@parent
داشبورد تحریریه
@endsection
@section('content')

<div class="admin-page-heading">
    <div>
        <span class="admin-eyebrow">JAVUNI / اتاق خبر</span>
        <h1>نمای کلی تحریریه</h1>
        <p>وضعیت محتوا و دسترسی سریع به ابزارهای مدیریت سایت.</p>
    </div>
    <a href="/admin-panel/posts/add" class="btn btn-primary"><i class="fa fa-plus"></i> افزودن نوشته</a>
</div>

<div class="admin-stat-grid">
    <a href="/admin-panel/posts" class="admin-stat-card stat-red">
        <span class="admin-stat-icon"><i class="fa fa-file-text-o"></i></span>
        <span class="admin-stat-copy">
            <span>همهٔ نوشته‌ها</span>
            <strong>{{{ number_format($stats['posts']) }}}</strong>
        </span>
    </a>
    <a href="/admin-panel/cats" class="admin-stat-card">
        <span class="admin-stat-icon"><i class="fa fa-folder-open-o"></i></span>
        <span class="admin-stat-copy">
            <span>دسته‌بندی‌ها</span>
            <strong>{{{ number_format($stats['categories']) }}}</strong>
        </span>
    </a>
    <a href="/admin-panel/sites" class="admin-stat-card stat-green">
        <span class="admin-stat-icon"><i class="fa fa-globe"></i></span>
        <span class="admin-stat-copy">
            <span>منابع خبری</span>
            <strong>{{{ number_format($stats['sources']) }}}</strong>
        </span>
    </a>
    <a href="/admin-panel/feeds" class="admin-stat-card stat-gold">
        <span class="admin-stat-icon"><i class="fa fa-rss"></i></span>
        <span class="admin-stat-copy">
            <span>فیدهای متصل</span>
            <strong>{{{ number_format($stats['feeds']) }}}</strong>
        </span>
    </a>
</div>

<div class="admin-dashboard-grid">
    <section class="admin-dashboard-main admin-panel-card">
        <div class="admin-panel-heading">
            <h2><i class="fa fa-clock-o"></i> تازه‌ترین نوشته‌ها</h2>
            <a href="/admin-panel/posts">مدیریت نوشته‌ها <i class="fa fa-angle-left"></i></a>
        </div>
        @if($posts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>عنوان</th>
                            <th>تاریخ ثبت</th>
                            <th>بازدید</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td><span class="admin-post-title">{{{ $post->title }}}</span></td>
                                <td><span class="admin-post-meta">{{{ substr((string) $post->created_at, 0, 10) }}}</span></td>
                                <td><span class="admin-post-meta">{{{ number_format((int) $post->views) }}}</span></td>
                                <td>
                                    <a href="/admin-panel/posts/edit/{{{ $post->id }}}" class="btn btn-info btn-xs">ویرایش</a>
                                    <a href="/news/{{{ $post->id }}}" class="btn btn-default btn-xs" target="_blank" rel="noopener">نمایش</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="admin-empty-state">
                <i class="fa fa-file-o"></i>
                هنوز نوشته‌ای ثبت نشده است.
                <p><a href="/admin-panel/posts/add">اولین نوشته را ایجاد کنید</a></p>
            </div>
        @endif
    </section>

    <aside class="admin-dashboard-aside">
        <section class="admin-panel-card">
            <div class="admin-panel-heading">
                <h2><i class="fa fa-bolt"></i> دسترسی سریع</h2>
            </div>
            <div class="admin-panel-body">
                <a class="admin-quick-link" href="/admin-panel/posts/add">
                    <i class="fa fa-pencil"></i><span>نوشتن مطلب جدید</span>
                </a>
                <a class="admin-quick-link" href="/admin-panel/feeds">
                    <i class="fa fa-rss"></i><span>مدیریت فیدهای خبری</span>
                </a>
                <a class="admin-quick-link" href="/admin-panel/cats">
                    <i class="fa fa-sitemap"></i><span>سامان‌دهی دسته‌ها</span>
                </a>
                <a class="admin-quick-link" href="/admin-panel/setting">
                    <i class="fa fa-cog"></i><span>تنظیمات سایت</span>
                </a>
            </div>
        </section>
    </aside>
</div>

@endsection
