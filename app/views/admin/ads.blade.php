@extends('layout.admin')
@section('page_title')
@parent
تبلیغات
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            تبلیغات
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-shopping-cart"></i> تبلیغات
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

{{Form::open(['files'=>'true'])}}
    <div class="row">
        <div class="col-lg-6 margin-20">
            {{Form::label('header','تبلیغات هدر')}}
            {{Form::textarea('header',$ads->header,['class'=>'form-control','rows'=>'5'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('top','تبلیغات بالای صفحه')}}
            {{Form::textarea('top',$ads->top,['class'=>'form-control','rows'=>'5'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('bottom','تبلیغات پایین صفحه')}}
            {{Form::textarea('bottom',$ads->bottom,['class'=>'form-control','rows'=>'5'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('side_top','تبلیغات بالای سایدبار')}}
            {{Form::textarea('side_top',$ads->side_top,['class'=>'form-control','rows'=>'5'])}}
        </div>
        <div class="clear"></div>

        <div class="col-lg-6 margin-20">
            {{Form::label('side_bottom','تبلیغات پایین سایدبار')}}
            {{Form::textarea('side_bottom',$ads->side_bottom,['class'=>'form-control','rows'=>'5'])}}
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