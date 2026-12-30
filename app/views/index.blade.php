<!DOCTYPE html>
<html direction="rtl" dir="rtl" lang="fa-IR">
<head>
    <meta charset="utf-8">
    <title>{{{ $setting->title }}}</title>
    <meta name="google-site-verification" content="jn8sxd8LIw4TZgNqSaCHH2U1Fdm00I7MhxXzNYfId4g" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{{ $setting->description }}}">
    <meta name="keywords" content="خبرگزاری فارس,خبر,خبرانلاین,خبرگزاری مهر,خبر ورزشی,خبرني,خبر جنوب,خبرگزاری ایسنا,خبر فارسی,خبرگزاری تسنیم,خبرانلاین,خبرانلاین سیاسی,خبرانلاین فارسی,خبرانلاین حوادث,خبرانلاین استقلال,خبرانلاین ویکی پدیا,خبرانلاین پارسیک,خبرانلاین ورزشی,خبرانلاین پرسپولیس,خبرانلاین خودرو,خبرگزاری مهر,خبرگزاری مهر فارس,خبرگزاری مهر اردبیل,خبرگزاری مهر همدان,خبرگزاری مهر مازندران,خبرگزاری مهر اصفهان,خبرگزاری مهر ورزشی,خبرگزاري مهر ورزشي,خبرگزاری مهر خوزستان,خبرگزاری مهر لرستان,خبر ورزشی,خبر ورزشی 90,خبر ورزشی انلاین,خبر ورزشی 3,خبر ورزشی والیبال,خبر ورزشی روزنامه,خبر ورزشی فوتبال,خبر ورزشی روز,خبر ورزشی سه,خبر ورزشی فوتبال ايران,خبرني,خبرني موبايل,خبرني يا طير,خبرنيوز,خبرني نبض الشارع,خبرني عاجل من المحافظات,خبرني الاردنية اليوم,خبر جنوب,خبر جنوب روزنامه,خبر جنوب شيراز,خبر جنوب ارشیو,خبر جنوب حوادث,خبرگزاری ایسنا,خبرگزاری ایسنا ورزشی,خبرگزاری ایسنا خراسان رضوی,خبرگزاری ایسنا فارس,خبرگزاری ایسنا اصفهان,خبرگزاری ایسنا خوزستان,خبرگزاری ایسنا کرمانشاه,خبرگزاری ایسنا لرستان,خبرگزاری ایسنا اخبار ورزشی,خبرگزاری ایسنا زنجان,خبر فارسی,خبر فارسی بی بی سی,خبر فارسی استرالیا,خبر فارسی هوشمند,خبر فارسی سوئد,خبر فارسی امریکا,خبر فارسی صدای امریکا,خبر فارسی انلاین,خبر فارسی دویچه وله,خبرگزاری تسنیم,خبرگزاری تسنیم ورزشی,خبرگزاری تسنیم همدان,خبرگزاری تسنیم ویکی پدیا,خبرگزاری تسنیم وابسته به,خبرگزاری تسنیم خراسان رضوی,خبرگزاری تسنیم گیلان,خبرگزاری تسنیم کردستان,خبرگزاری تسنیم مازندران,خبرگزاری تسنیم اصفهان,خبر">
    <meta name="robots" content="index,follow" />

    <script src="/js/jquery.js"></script>
    <script src="/js/bootstrap.rtl.min.js"></script>
    <link href="/css/bootstrap.rtl.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="/css/style.css">
</head>
<body class="homepage">
<div class="container home-shell">
    <header id="header" class="home-header" role="banner">
        <div class="home-header-inner">
            <div class="home-brand">
                <span class="home-brand-kicker">روایت تازه از دنیای خبر</span>
                <h1 class="home-brand-title"><a href="http://javuni" title="{{{ $setting->title }}}">{{{ $setting->title }}}</a></h1>
                <p class="home-brand-description">{{{ $setting->description }}}</p>
            </div>
            <div class="home-header-aside" aria-hidden="true">
                <span class="home-header-mark">خبر، از زاویه‌ای تازه</span>
                <span class="home-header-line"></span>
                <span class="home-header-note">تازه‌ترین روایت‌ها در یک نگاه</span>
            </div>
        </div>
    </header>

    <section id="nav" class="home-navigation" aria-label="فهرست اصلی">
        <nav class="navbar navbar-inverse">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar" aria-controls="myNavbar" aria-expanded="false" aria-label="نمایش فهرست">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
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
    </section>

    <div class="home-google-search">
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

    <main class="home-main" id="main-content">
        <div class="row home-content-row">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 home-feed">
                <div class="home-section-intro">
                    <span class="home-eyebrow">صفحه نخست / تازه‌ترین‌ها</span>
                    <h2>خبرها و روایت‌های امروز</h2>
                    <p>آنچه باید بدانید، یک‌جا و به‌روز.</p>
                </div>

                @if(!empty($ads->top))
                    <aside class="panel panel-default home-ad home-ad-top" aria-label="تبلیغات">
                        <div class="panel-heading"><strong>تبلیغات</strong></div>
                        <div class="ads">{{$ads->top}}</div>
                        <div class="clear"></div>
                    </aside>
                @endif

                @foreach($categs as $cat)
                    <?php
                        $items = Post::where('cat',$cat->id);
                        $last = $items->orderBy('created_at','desc')->first();
                        $posts = $items->orderBy('created_at','desc')->skip(1)->take(9)->get();
                    ?>
                    @if(isset($last))
                        <?php $site = Site::find($last->site); if (!$site) $site = Site::find(1); ?>
                        <section class="panel panel-default home-category" aria-label="{{{ $cat->name }}}">
                            <div class="panel-heading home-category-heading">
                                <div class="home-heading-label">
                                    <span class="home-eyebrow">دسته‌بندی خبر</span>
                                    <h2><a href="/category/{{{ $cat->id }}}">{{{ $cat->name }}}</a></h2>
                                </div>
                                <a class="home-heading-link" href="/category/{{{ $cat->id }}}">همهٔ خبرها <i class="fa fa-long-arrow-left" aria-hidden="true"></i></a>
                            </div>
                            <div class="list-group home-category-list">
                                <article class="list-group-item home-feature">
                                    <a class="home-feature-image" href="/news/{{{ $last->id }}}" aria-label="{{{ $last->title }}}">
                                        <img src="{{{ javuni_safe_url($last->thumbnail) }}}" class="thumbnail" alt="" loading="lazy">
                                    </a>
                                    <div class="home-feature-content">
                                        <span class="home-feature-label">آخرین خبر این بخش</span>
                                        <h3><a href="/news/{{{ $last->id }}}">{{{ $last->title }}}</a></h3>
                                        <div class="item-info home-feature-meta">
                                            <ul>
                                                <li><i class="fa fa-clock-o" aria-hidden="true"></i> {{{ jDate::forge($last->created_at)->format('date') }}}</li>
                                                <li><i class="fa fa-sitemap" aria-hidden="true"></i> <a href="/category/{{{ $cat->id }}}">{{{ $cat->name }}}</a></li>
                                                <li><i class="fa fa-rss" aria-hidden="true"></i> <a href="/source/{{{ $site->id }}}">{{{ $site->name }}}</a></li>
                                                <li><i class="fa fa-bar-chart" aria-hidden="true"></i> {{{ $last->views }}}</li>
                                            </ul>
                                        </div>
                                        <p class="text home-feature-summary">{{{ $last->description }}}</p>
                                    </div>
                                    <div class="clear"></div>
                                </article>
                                @foreach($posts as $post)
                                    <a href="/news/{{{ $post->id }}}" class="list-group-item home-story-link"><span class="home-story-bullet" aria-hidden="true"></span><span>{{{ $post->title }}}</span><i class="fa fa-angle-left" aria-hidden="true"></i></a>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach

                @if(!empty($ads->bottom))
                    <aside class="panel panel-default home-ad home-ad-bottom" aria-label="تبلیغات">
                        <div class="panel-heading"><strong>تبلیغات</strong></div>
                        <div class="ads">{{$ads->bottom}}</div>
                        <div class="clear"></div>
                    </aside>
                @endif
            </div>

            <aside class="col-lg-4 col-md-4 col-sm-4 col-xs-12 home-sidebar" aria-label="جستجو و بخش‌های دیگر">
                <div class="home-search-card">
                    <div class="home-sidebar-kicker">دنبال چه می‌گردید؟</div>
                    <h2>جستجو در خبرها</h2>
                    <div class="home-search-form">
                        {{Form::open(['url'=>'/search'])}}
                            {{Form::text('search',null,['class'=>'form-control','placeholder'=>'عبارت موردنظر را بنویسید…','aria-label'=>'جستجو در خبرها'])}}
                            {{Form::submit('جستجو',['class'=>'btn btn-info'])}}
                        {{Form::close()}}
                    </div>
                </div>

                @if(!empty($ads->side_top))
                    <div class="panel panel-default margin-20 home-ad home-ad-side-top">
                        <div class="panel-heading"><strong>تبلیغات</strong></div>
                        <div class="ads">{{$ads->side_top}}</div>
                        <div class="clear"></div>
                    </div>
                @endif

                <section class="panel panel-default home-sidebar-panel home-latest">
                    <div class="panel-heading"><span class="home-sidebar-kicker">در جریان باشید</span><h2>آخرین مطالب</h2></div>
                    <div class="list-group">
                        @foreach($lasts as $last)
                            <a href="{{{ asset('/news/'.$last->id) }}}" class="list-group-item home-latest-link"><span class="home-story-bullet" aria-hidden="true"></span><span>{{{ $last->title }}}</span></a>
                        @endforeach
                    </div>
                </section>

                <section class="panel panel-default home-sidebar-panel home-topics">
                    <div class="panel-heading"><span class="home-sidebar-kicker">از هر موضوع</span><h2>موضوعات</h2></div>
                    <div class="list-group">
                        @foreach($cats as $cat)
                            <a href="{{{ asset('/category/'.$cat->id) }}}" class="list-group-item home-topic-link">{{{ $cat->name }}} <i class="fa fa-angle-left" aria-hidden="true"></i></a>
                        @endforeach
                    </div>
                </section>

                <section class="panel panel-default home-sidebar-panel home-pages">
                    <div class="panel-heading"><span class="home-sidebar-kicker">بیشتر بخوانید</span><h2>برگه‌ها</h2></div>
                    <div class="list-group">
                        @foreach($pages as $page)
                            <a href="{{{ asset('/pages/'.$page->id) }}}" class="list-group-item home-page-link">{{{ $page->title }}} <i class="fa fa-angle-left" aria-hidden="true"></i></a>
                        @endforeach
                    </div>
                </section>

                @if(!empty($ads->side_bottom))
                    <div class="panel panel-default home-ad home-ad-side-bottom">
                        <div class="panel-heading"><strong>تبلیغات</strong></div>
                        <div class="ads">{{$ads->side_bottom}}</div>
                        <div class="clear"></div>
                    </div>
                @endif
            </aside>
        </div>
    </main>

    <footer id="footer" class="home-footer">
        <div class="home-footer-brand">{{{ $setting->title }}}</div>
        <div class="home-footer-copy">{{ javuni_safe_html($setting->copyright) }}</div>
    </footer>
</div>
</body>
</html>
