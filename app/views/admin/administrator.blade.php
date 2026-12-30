@extends('layout.admin')
@section('page_title')
@parent
پروفایل مدیر
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            پروفایل مدیر
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-user"></i> پروفایل مدیر
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->
{{Form::open(['files'=>'true'])}}
	<div class="row margin-20">
		<div class="col-md-6">
	          @foreach($errors->all() as $error)
	              <p style="color:red;">{{{ $error }}}</p>
	          @endforeach
	          
			{{Form::label('username','نام کاربری',['class'=>'margin-20'])}}
			{{Form::text('username',$user->username,['class'=>'form-control'])}}

			{{Form::label('email','ایمیل',['class'=>'margin-20'])}}
			{{Form::text('email',$user->email,['class'=>'form-control','rows'=>'4'])}}
			
			{{Form::submit('اعمال تغییرات',['class'=>'btn btn-info margin-20'])}}
		</div>
	</div>
{{Form::close()}}
<!-- /.row -->

        <div class="btm"></div>

@endsection