<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>نتایج جستجو: {{{ str_replace('-',' ',$query) }}} | {{{ $setting->title }}}</title>
    <meta name="google-site-verification" content="jn8sxd8LIw4TZgNqSaCHH2U1Fdm00I7MhxXzNYfId4g">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{{ $setting->description }}}">
    <meta name="robots" content="index,follow">
    <script src="/js/jquery.js"></script>
    <script src="/js/bootstrap.rtl.min.js"></script>
    <link href="/css/bootstrap.rtl.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="/css/font-awesome.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="site-body search-page inner-page">
<div class="container site-shell">
    <header id="header" class="site-header">
        <a class="site-brand" href="/" aria-label="صفحهٔ اصلی {{{ $setting->title }}}">
            <img src="{{{ javuni_safe_url($setting->logo) }}}" alt="{{{ $setting->title }}}">
        </a>
        @if(!empty($ads->header))
            <div class="header-ad"><img src="/img/468x60.jpg" class="top-ads" alt="تبلیغات"></div>
        @endif
    </header>

    <div id="nav" class="site-navigation">
        <nav class="navbar navbar-inverse" aria-label="فهرست اصلی">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar" aria-controls="myNavbar" aria-expanded="false" aria-label="نمایش فهرست">
                        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav">
                        @foreach($links as $link)
                            <li @if(Request::url() == $link->url) class="active" @endif><a href="{{{ javuni_safe_url($link->url) }}}">{{{ $link->name }}}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="site-google-search" role="search" aria-label="جستجوی سایت با گوگل">
        <script>
            (function() {
                var cx = '002806619649729334230:i26ikdpm-kw';
                var gcse = document.createElement('script');
                gcse.type = 'text/javascript';
                gcse.async = true;
                gcse.src = 'https://cse.google.com/cse.js?cx=' + cx;
                var s = document.getElementsByTagName('script')[0];
                s.parentNode.insertBefore(gcse, s);
            })();
        </script>
        <gcse:search></gcse:search>
    </div>

    <div class="row page-layout">
        <main class="col-lg-8 col-md-8 col-sm-8 col-xs-12 page-main" id="main-content">
            <header class="page-intro archive-intro">
                <p class="section-kicker">جستجو در خبرها</p>
                <h1>نتایج جستجو برای «{{{ str_replace('-',' ',$query) }}}»</h1>
                <p class="page-intro-description">خبرهای مرتبط با عبارت جستجوی شما</p>
            </header>

            @if(!empty($ads->top))
                <section class="panel panel-default ad-panel" aria-label="تبلیغات">
                    <div class="panel-heading"><strong>تبلیغات</strong></div>
                    <div class="ads">{{$ads->top}}</div>
                </section>
            @endif

            <section class="panel panel-default archive-panel" aria-label="نتایج جستجو">
                <div class="panel-heading"><h2 class="section-title">مطالب پیدا شده</h2></div>
                <div class="list-group article-list">
                    @foreach($posts as $post)
                        <?php $site = Site::find($post->site); if (!$site) $site = Site::find(1); ?>
                        <?php $postcat = Cat::find($post->cat); if (!$postcat) $postcat = Cat::find(1); ?>
                        <?php
                            $terms = explode(' ', str_replace('-', ' ', $query));
                            $title = $post->title;
                            $description = $post->description;
                            foreach ($terms as $term) {
                                if (strlen($term) > 6) {
                                    $title = str_replace($term, '<mark>'.$term.'</mark>', $title);
                                    $description = str_replace($term, '<strong><mark>'.$term.'</mark></strong>', $description);
                                }
                            }
                        ?>
                        <article class="list-group-item article-card">
                            <a href="/news/{{{ $post->id }}}" class="article-card-image" aria-label="{{{ $post->title }}}">
                                <img src="{{{ javuni_safe_url($post->thumbnail) }}}" class="thumbnail" alt="" loading="lazy">
                            </a>
                            <div class="article-card-body">
                                <h3 class="article-card-title"><a href="/news/{{{ $post->id }}}">{{ javuni_safe_html($title) }}</a></h3>
                                <ul class="item-info article-meta">
                                    <li><i class="fa fa-clock-o" aria-hidden="true"></i> {{{ jDate::forge($post->created_at)->format('date') }}}</li>
                                    <li><i class="fa fa-sitemap" aria-hidden="true"></i> <a href="/category/{{{ $postcat->id }}}">{{{ $postcat->name }}}</a></li>
                                    <li><i class="fa fa-rss" aria-hidden="true"></i> <a href="/source/{{{ $site->id }}}">{{{ $site->name }}}</a></li>
                                    <li><i class="fa fa-bar-chart" aria-hidden="true"></i> {{{ $post->views }}} بازدید</li>
                                </ul>
                                <p class="text article-excerpt">{{ javuni_safe_html($description) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
            <nav class="archive-pagination" aria-label="صفحه‌های نتایج">{{$posts->links()}}</nav>
        </main>

        <aside class="col-lg-4 col-md-4 col-sm-4 col-xs-12 page-sidebar" aria-label="نوار کناری">
            <div class="sidebar-search" role="search">
                <h2 class="sidebar-heading">دوباره جستجو کنید</h2>
                {{Form::open(['url'=>'/search','class'=>'search-form'])}}
                    {{Form::text('search',null,['class'=>'form-control','placeholder'=>'عبارت موردنظر را بنویسید','aria-label'=>'عبارت جستجو'])}}
                    {{Form::submit('جستجو',['class'=>'btn btn-info'])}}
                {{Form::close()}}
            </div>
            @if(!empty($ads->side_top))
                <section class="panel panel-default ad-panel sidebar-panel" aria-label="تبلیغات">
                    <div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->side_top}}</div>
                </section>
            @endif
            <section class="panel panel-default sidebar-panel sidebar-latest">
                <div class="panel-heading"><h2 class="sidebar-heading">آخرین مطالب</h2></div>
                <div class="list-group">
                    @foreach($lasts as $last)
                        <a href="{{{ asset('/news/'.$last->id) }}}" class="list-group-item">{{{ $last->title }}}</a>
                    @endforeach
                </div>
            </section>
            <section class="panel panel-default sidebar-panel sidebar-categories">
                <div class="panel-heading"><h2 class="sidebar-heading">موضوعات</h2></div>
                <div class="list-group">
                    @foreach($cats as $cat)
                        <a href="{{{ asset('/category/'.$cat->id) }}}" class="list-group-item">{{{ $cat->name }}}</a>
                    @endforeach
                </div>
            </section>
            <section class="panel panel-default sidebar-panel sidebar-pages">
                <div class="panel-heading"><h2 class="sidebar-heading">برگه‌ها</h2></div>
                <div class="list-group">
                    @foreach($pages as $page)
                        <a href="{{{ asset('/pages/'.$page->id) }}}" class="list-group-item">{{{ $page->title }}}</a>
                    @endforeach
                </div>
            </section>
            @if(!empty($ads->side_bottom))
                <section class="panel panel-default ad-panel sidebar-panel" aria-label="تبلیغات">
                    <div class="panel-heading"><strong>تبلیغات</strong></div><div class="ads">{{$ads->side_bottom}}</div>
                </section>
            @endif
        </aside>
    </div>
    <footer id="footer" class="site-footer">{{ javuni_safe_html($setting->copyright) }}</footer>
</div>
</body>
</html>
