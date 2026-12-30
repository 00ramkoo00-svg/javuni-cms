<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>{{{ $post->title }}} | {{{ $setting->title }}}</title>
    <meta name="google-site-verification" content="jn8sxd8LIw4TZgNqSaCHH2U1Fdm00I7MhxXzNYfId4g">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{{ $post->description }}}">
    <script src="/js/jquery.js"></script>
    <script src="/js/bootstrap.rtl.min.js"></script>
    <link href="/css/bootstrap.rtl.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="/css/font-awesome.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="site-body static-page inner-page">
<div class="container site-shell">
    <header id="header" class="site-header">
        <a class="site-brand" href="/" aria-label="صفحهٔ اصلی {{{ $setting->title }}}"><img src="{{{ javuni_safe_url($setting->logo) }}}" alt="{{{ $setting->title }}}"></a>
        @if(!empty($ads->header))
            <div class="header-ad"><img src="/img/468x60.jpg" class="top-ads" alt="تبلیغات"></div>
        @endif
    </header>
    <div id="nav" class="site-navigation">
        <nav class="navbar navbar-inverse" aria-label="فهرست اصلی">
            <div class="container-fluid">
                <div class="navbar-header"><button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar" aria-controls="myNavbar" aria-expanded="false" aria-label="نمایش فهرست"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button></div>
                <div class="collapse navbar-collapse" id="myNavbar"><ul class="nav navbar-nav">
                    @foreach($links as $link)
                        <li @if(Request::url() == $link->url) class="active" @endif><a href="{{{ javuni_safe_url($link->url) }}}">{{{ $link->name }}}</a></li>
                    @endforeach
                </ul></div>
            </div>
        </nav>
    </div>
    <div class="row page-layout">
        <main class="col-lg-8 col-md-8 col-sm-8 col-xs-12 page-main" id="main-content">
            @if(!empty($ads->top))
                <section class="panel panel-default ad-panel" aria-label="تبلیغات"><div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->top}}</div></section>
            @endif
            <article class="post story-post static-post">
                <header class="story-header"><p class="section-kicker">برگه‌های سایت</p><h1>{{{ $post->title }}}</h1></header>
                <div class="content story-content">{{ javuni_safe_html($post->content) }}</div>
            </article>
            @if(!empty($ads->bottom))
                <section class="panel panel-default ad-panel" aria-label="تبلیغات"><div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->bottom}}</div></section>
            @endif
        </main>
        <aside class="col-lg-4 col-md-4 col-sm-4 col-xs-12 page-sidebar" aria-label="نوار کناری">
            <div class="sidebar-search" role="search"><h2 class="sidebar-heading">در خبرها جستجو کنید</h2>
                {{Form::open(['url'=>'/search','class'=>'search-form'])}}
                    {{Form::text('search',null,['class'=>'form-control','placeholder'=>'عبارت موردنظر را بنویسید','aria-label'=>'عبارت جستجو'])}}
                    {{Form::submit('جستجو',['class'=>'btn btn-info'])}}
                {{Form::close()}}
            </div>
            @if(!empty($ads->side_top))<section class="panel panel-default ad-panel sidebar-panel" aria-label="تبلیغات"><div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->side_top}}</div></section>@endif
            <section class="panel panel-default sidebar-panel"><div class="panel-heading"><h2 class="sidebar-heading">آخرین مطالب</h2></div><div class="list-group">@foreach($lasts as $last)<a href="{{{ asset('/news/'.$last->id) }}}" class="list-group-item">{{{ $last->title }}}</a>@endforeach</div></section>
            <section class="panel panel-default sidebar-panel"><div class="panel-heading"><h2 class="sidebar-heading">موضوعات</h2></div><div class="list-group">@foreach($cats as $cat)<a href="{{{ asset('/category/'.$cat->id) }}}" class="list-group-item">{{{ $cat->name }}}</a>@endforeach</div></section>
            <section class="panel panel-default sidebar-panel"><div class="panel-heading"><h2 class="sidebar-heading">برگه‌ها</h2></div><div class="list-group">@foreach($pages as $page)<a href="{{{ asset('/pages/'.$page->id) }}}" class="list-group-item">{{{ $page->title }}}</a>@endforeach</div></section>
            @if(!empty($ads->side_bottom))<section class="panel panel-default ad-panel sidebar-panel" aria-label="تبلیغات"><div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->side_bottom}}</div></section>@endif
        </aside>
    </div>
    <footer id="footer" class="site-footer">{{ javuni_safe_html($setting->copyright) }}</footer>
</div>
</body>
</html>
