@extends('layout.admin')
@section('page_title')
@parent
تنظیمات
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            تنظیمات
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-cogs"></i> تنظیمات
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

{{Form::open(['files'=>'true'])}}
    @foreach($errors->all() as $error)
        <p style="color:red;">{{{ $error }}}</p>
    @endforeach
    <div class="row">
        <div class="col-lg-6 margin-20">
            {{Form::label('title','عنوان سایت')}}
            {{Form::text('title',$setting->title,['class'=>'form-control'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('description','توضیحات کوتاه درباره سایت')}}
            {{Form::textarea('description',$setting->description,['class'=>'form-control','rows'=>'4'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('email','آدرس ایمیل مدیر')}}
            {{Form::text('email',$setting->email,['class'=>'form-control'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('copyright','متن کپیرایت')}}
            {{Form::text('copyright',$setting->copyright,['class'=>'form-control'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-3 margin-20">
            {{Form::label('file','لوگو سایت')}}
            {{Form::file('file')}}
        </div>
        <div class="col-lg-3 margin-20">
            <img src="{{{ javuni_safe_url($setting->logo) }}}" class="thumbnail margin-20" style="width:100%;">
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::submit('ذخیره تغییرات',['class'=>'btn btn-info  margin-20'])}}
        </div>
        <div class="clear"></div>

    </div>
{{Form::close()}}

        <div class="btm"></div>

@endsection