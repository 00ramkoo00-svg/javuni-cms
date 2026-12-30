@extends('layout.admin')
@section('page_title')
@parent
تست فید
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            تست فید
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-rss"></i> تست فید
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">

	<div class="col-md-12">
	    <div class="alert alert-warning">
	    	قبل از افزودن فید، یک صفحه از سایت مورد نظر را تست کنید تا پیش نمایشی از نحوه نمایش مطالب را ببینید.
	    </div>
	</div>

	{{Form::open(['url'=>'/admin-panel/feeds/test/page'])}}
		<div class="col-md-12 margin-20">
			<div class="col-md-4">
				{{Form::text('url',null,['class'=>'form-control','placeholder'=>'آدرس صفحه را اینجا وارد کنید'])}}
			</div>
			<div class="col-md-4">
				{{Form::submit('تایید',['class'=>'btn btn-info'])}}
			</div>
		</div>
	{{Form::close()}}
	
	<div class="col-md-12 margin-20">
	    <div class="alert alert-warning margin-20">
	    	برای تست فید، آدرس فید مورد نظر را در کادر زیر وارد کنید.
	    </div>
	</div>

	{{Form::open()}}
		<div class="col-md-12">
			<div class="col-md-4">
				{{Form::text('url',null,['class'=>'form-control','placeholder'=>'آدرس فید'])}}
			</div>
			<div class="col-md-4">
				{{Form::submit('تایید',['class'=>'btn btn-info'])}}
			</div>
		</div>
	{{Form::close()}}
	
</div>
<!-- /.row -->
        <div class="btm"></div>

@endsection