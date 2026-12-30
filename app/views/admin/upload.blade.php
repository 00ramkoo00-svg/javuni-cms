@extends('layout.admin')
@section('page_title')
@parent
آپلود عکس
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            آپلود عکس
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-upload"></i> آپلود عکس
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
	<div class="col-lg-12 margin-20">

        @foreach($errors->all() as $error)
            <p style="color:red;">{{{ $error }}}</p>
        @endforeach

		<div class="col-md-4 margin-20">
			{{Form::open(['files'=>'true'])}}
				{{Form::label('file','انتخاب تصویر')}}
				{{Form::file('file')}}
				{{Form::submit('آپلود',['class'=>'btn btn-info margin-20'])}}
				{{Form::reset('ریست',['class'=>'btn btn-info margin-20'])}}
			{{Form::close()}}
		</div>
		<div class="col-md-8">
				
		    @if(Session::has('src'))
		    <pre>
		      {{{ asset('/uploads/'.Session::get('src')) }}}
		    </pre>
		    <img src="/uploads/{{{ Session::get('src') }}}" style="height:100px;">
		    @endif

		</div>
	</div>
</div>
<!-- /.row -->
        <div class="btm"></div>

@endsection