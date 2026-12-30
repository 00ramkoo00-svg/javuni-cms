@extends('layout.admin')
@section('page_title')
@parent
افزودن نوشته جدید
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            افزودن نوشته جدید
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li>
                <i class="fa fa-list"></i>  <a href="/admin-panel/posts">نوشته ها</a>
            </li>
            <li class="active">
                <i class="fa fa-edit"></i> افزودن نوشته جدید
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

        <div class="col-lg-12">
            {{Form::label('title','عنوان')}}
            {{Form::text('title',null,['class'=>'form-control input-lg'])}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::label('content','متن')}}
            {{Form::textarea('content',null,['class'=>'form-control'])}}
            <script>
                CKEDITOR.replace( 'content' );
            </script>
        </div>

        <div class="col-lg-6 margin-20">
            {{Form::label('description','چکیده')}}
            {{Form::textarea('description',null,['class'=>'form-control','rows'=>'4'])}}
        </div>

        <div class="col-lg-6 margin-20">
            {{Form::label('tag','برچسب ها (با "," جدا کنید)')}}
            {{Form::textarea('tag',null,['class'=>'form-control','rows'=>'4'])}}
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('cat','دسته بندی')}}
            <select name="cat" class="form-control" style="padding: 0 10px;">
                @foreach($cats as $cat)
                    <option value="{{{ $cat->id }}}">{{{ $cat->name }}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('site','منبع')}}
            <select name="site" class="form-control" style="padding: 0 10px;">
                @foreach($sites as $site)
                    <option value="{{{ $site->id }}}">{{{ $site->name }}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('source','لینک منبع')}}
            {{Form::text('source',null,['class'=>'form-control'])}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::label('file','تصویر بند انگشتی')}}
            {{Form::file('file')}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::submit('انتشار',['class'=>'btn btn-info'])}}
        </div>

    </div>
{{Form::close()}}

        <div class="btm"></div>

@endsection