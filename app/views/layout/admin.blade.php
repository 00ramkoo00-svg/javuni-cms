<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@section('page_title') @show</title>

    <!-- Bootstrap Core CSS -->
    <link href="/admin/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Core CSS RTL-->
    <link href="/admin/css/bootstrap-rtl.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="/admin/css/sb-admin.css" rel="stylesheet">
    <link href="/admin/css/sb-admin-rtl.css" rel="stylesheet">
    <link href="/admin/css/javuni-admin.css?v=4" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="/admin/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- CKEditor -->
    <script src="/admin/ckeditor/ckeditor.js"></script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body class="admin-shell">

    <div id="wrapper" class="admin-wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top admin-topbar" role="navigation">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header admin-brand">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#admin-sidebar" aria-controls="admin-sidebar" aria-expanded="false" aria-label="باز و بسته کردن منو">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand admin-brand-link" href="/admin-panel">
                    <span class="admin-brand-mark"><i class="fa fa-newspaper-o"></i></span>
                    <span class="admin-brand-copy"><strong>Javuni</strong><small>اتاق خبر</small></span>
                </a>
            </div>
            <!-- Top Menu Items -->
            <ul class="nav navbar-right top-nav admin-top-links">
                <li class="admin-site-link"><a href="/" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> مشاهده سایت</a></li>
                <li class="dropdown admin-user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="admin-avatar"><i class="fa fa-user"></i></span> {{{ Auth::user()->username }}} <b class="caret"></b></a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="/admin-panel/profile"><i class="fa fa-fw fa-user"></i> پروفایل</a>
                        </li>
                        <li>
                            <a href="/admin-panel/pass"><i class="fa fa-fw fa-key"></i> تغییر رمز عبور</a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            {{Form::open(['url'=>'/logout','style'=>'display:inline;'])}}{{Form::submit('خروج',['class'=>'btn btn-link admin-logout-menu'])}}{{Form::close()}}
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <aside id="admin-sidebar" class="collapse admin-sidebar">
            <div class="admin-sidebar-user">
                <span class="admin-sidebar-avatar"><i class="fa fa-user"></i></span>
                <span><strong>{{{ Auth::user()->username }}}</strong><small>مدیریت محتوای Javuni</small></span>
            </div>
            <ul class="admin-nav">
                    <li class="admin-nav-label">نمای کلی</li>
                    <li @if(Request::is('admin-panel')) class="active" @endif>
                        <a href="/admin-panel"><i class="fa fa-fw fa-dashboard"></i> داشبورد</a>
                    </li>
                    <li class="admin-nav-label">تحریریه</li>
                    <li @if(Request::is('admin-panel/posts*')) class="active" @endif>
                        <a href="/admin-panel/posts"><i class="fa fa-fw fa-file-text-o"></i> نوشته ها </a>
                    </li>
                    <li @if(Request::is('admin-panel/archive*')) class="active" @endif>
                        <a href="/admin-panel/archive"><i class="fa fa-fw fa-file-text-o"></i> آرشیو </a>
                    </li>
                    <li @if(Request::is('admin-panel/pages*')) class="active" @endif>
                        <a href="/admin-panel/pages"><i class="fa fa-fw fa-file-text-o"></i> برگه ها </a>
                    </li>
                    <li class="admin-nav-label">منابع و دسته‌بندی</li>
                    <li @if(Request::is('admin-panel/search-tags*')) class="active" @endif>
                        <a href="/admin-panel/search-tags"><i class="fa fa-fw fa-search"></i> جستجو ها </a>
                    </li>
                    <li @if(Request::is('admin-panel/filters*')) class="active" @endif>
                        <a href="/admin-panel/filters"><i class="fa fa-fw fa-filter"></i> فیلتر کلمات </a>
                    </li>
                    <li @if(Request::is('admin-panel/feeds*')) class="active" @endif>
                        <a href="/admin-panel/feeds"><i class="fa fa-fw fa-rss"></i> فیدها </a>
                    </li>
                    <li @if(Request::is('admin-panel/wpfeeds*')) class="active" @endif>
                        <a href="/admin-panel/wpfeeds"><i class="fa fa-fw fa-rss"></i> فید سایت های وردپرسی </a>
                    </li>
                    <li @if(Request::is('admin-panel/cats*')) class="active" @endif>
                        <a href="/admin-panel/cats"><i class="fa fa-fw fa-sitemap"></i> دسته بندی</a>
                    </li>
                    <li @if(Request::is('admin-panel/sites*')) class="active" @endif>
                        <a href="/admin-panel/sites"><i class="fa fa-fw fa-globe"></i> منابع</a>
                    </li>
                    <li class="admin-nav-label">تنظیمات سایت</li>
                    <li @if(Request::is('admin-panel/upload*')) class="active" @endif>
                        <a href="/admin-panel/upload"><i class="fa fa-fw fa-upload"></i> آپلود عکس</a>
                    </li>
                    <li @if(Request::is('admin-panel/setting*')) class="active" @endif>
                        <a href="/admin-panel/setting"><i class="fa fa-fw fa-cogs"></i> تنظیمات</a>
                    </li>
                    <li @if(Request::is('admin-panel/menu*')) class="active" @endif>
                        <a href="/admin-panel/menu"><i class="fa fa-fw fa-list"></i> منو اصلی</a>
                    </li>
                    <li @if(Request::is('admin-panel/ads*')) class="active" @endif>
                        <a href="/admin-panel/ads"><i class="fa fa-fw fa-shopping-cart"></i> تبلیغات</a>
                    </li>
            </ul>
        </aside>

        <div id="page-wrapper" class="admin-page-wrapper">

            <div class="container-fluid admin-page-content">

                @if(Session::has('message'))
                <div class="alert alert-success admin-alert">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{{ Session::get('message') }}}
                </div>
                @endif
                @if(Session::has('error'))
                <div class="alert alert-danger admin-alert">
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
                  {{{ Session::get('error') }}}
                </div>
                @endif

                @yield('content')

                <footer class="admin-footer">Javuni <span>·</span> مدیریت محتوای سایت</footer>
            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="/admin/js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="/admin/js/bootstrap.min.js"></script>

</body>

</html>
