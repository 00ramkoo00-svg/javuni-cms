@extends('layout.admin')
@section('page_title')
@parent
تغییر رمز عبور
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            تغییر رمز عبور
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-key"></i> تغییر رمز عبور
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
	          
			{{Form::label('old','رمز عبور قبلی',['class'=>'margin-20'])}}
			{{Form::password('old',['class'=>'form-control'])}}
			
			{{Form::label('password','رمز عبور جدید',['class'=>'margin-20'])}}
			{{Form::password('password',['class'=>'form-control'])}}
			
			{{Form::label('password_confirmation','تکرار رمز عبور جدید',['class'=>'margin-20'])}}
			{{Form::password('password_confirmation',['class'=>'form-control'])}}
			
			{{Form::submit('اعمال تغییرات',['class'=>'btn btn-info margin-20'])}}
		</div>
	</div>
{{Form::close()}}
<!-- /.row -->

        <div class="btm"></div>

@endsection