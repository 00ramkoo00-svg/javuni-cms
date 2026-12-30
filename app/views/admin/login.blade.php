<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ورود مدیران | Javuni</title>
    <link href="/admin/css/bootstrap.min.css" rel="stylesheet">
    <link href="/admin/css/bootstrap-rtl.min.css" rel="stylesheet">
    <link href="/admin/css/sb-admin.css" rel="stylesheet">
    <link href="/admin/css/sb-admin-rtl.css" rel="stylesheet">
    <link href="/admin/css/javuni-admin.css?v=2" rel="stylesheet">
    <link href="/admin/font-awesome/css/font-awesome.min.css" rel="stylesheet">
</head>
<body class="admin-login-page">
    <main class="admin-login-card">
        <div class="admin-login-brand">
            <span class="admin-brand-mark"><i class="fa fa-newspaper-o"></i></span>
            <h1>Javuni</h1>
            <p>ورود به اتاق خبر و مدیریت سایت</p>
        </div>

        @if(Session::has('message'))
            <div class="alert alert-danger">{{{ Session::get('message') }}}</div>
        @endif

        {{Form::open(['url'=>'/login'])}}
            {{Form::text('username',null,['class'=>'form-control','placeholder'=>'نام کاربری','autocomplete'=>'username','autofocus'=>true])}}
            {{Form::password('password',['class'=>'form-control','placeholder'=>'رمز عبور','autocomplete'=>'current-password'])}}
            {{Form::submit('ورود به پنل',['class'=>'btn btn-block'])}}
        {{Form::close()}}

        <a class="admin-login-back" href="/"><i class="fa fa-arrow-right"></i> بازگشت به سایت</a>
    </main>
    <script src="/admin/js/jquery.js"></script>
    <script src="/admin/js/bootstrap.min.js"></script>
</body>
</html>
