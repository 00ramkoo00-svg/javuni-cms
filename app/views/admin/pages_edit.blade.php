@extends('layout.admin')
@section('page_title')
@parent
برگه ها | ویرایش: {{{ $post->title }}}
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            برگه ها <small> | ویرایش: {{{ $post->title }}}</small>
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li>
                <i class="fa fa-list"></i>  <a href="/admin-panel/pages">برگه ها</a>
            </li>
            <li class="active">
                <i class="fa fa-edit"></i> ویرایش: {{{ $post->title }}}
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->


{{Form::open(['files'=>'true'])}}
    <div class="row">

        <div class="col-lg-12">
            {{Form::label('title','عنوان')}}
            {{Form::text('title',$post->title,['class'=>'form-control input-lg'])}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::label('content','متن')}}
            {{Form::textarea('content',$post->content,['class'=>'form-control'])}}
            <script>
                CKEDITOR.replace( 'content' );
            </script>
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::label('description','چکیده')}}
            {{Form::textarea('description',$post->description,['class'=>'form-control','rows'=>'4'])}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::submit('اعمال تغییرات',['class'=>'btn btn-info'])}}
        </div>

    </div>
{{Form::close()}}

        <div class="btm"></div>

@endsection