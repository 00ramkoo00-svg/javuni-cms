@extends('layout.admin')
@section('page_title')
@parent
ویرایش: {{{ $post->title }}}
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            ویرایش: {{{ $post->title }}}
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li>
                <i class="fa fa-list"></i>  <a href="/admin-panel/posts">نوشته ها</a>
            </li>
            <li class="active">
                <i class="fa fa-edit"></i> ویرایش: {{{ $post->title }}}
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
            {{Form::text('title',$post->title,['class'=>'form-control input-lg'])}}
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::label('content','متن')}}
            {{Form::textarea('content',$post->content,['class'=>'form-control'])}}
            <script>
                CKEDITOR.replace( 'content' );
            </script>
        </div>

        <div class="col-lg-6 margin-20">
            {{Form::label('description','چکیده')}}
            {{Form::textarea('description',$post->description,['class'=>'form-control','rows'=>'4'])}}
        </div>

        <div class="col-lg-6 margin-20">
            {{Form::label('tag','برچسب ها (با "," جدا کنید)')}}
            <textarea name="tag" type="text" rows="4" class="form-control">@foreach($post->tags as $tag){{{ $tag->name }}},@endforeach</textarea>
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('cat','دسته بندی')}}
            <select name="cat" class="form-control" style="padding: 0 10px;">
                @foreach($cats as $cat)
                    <option value="{{{ $cat->id }}}" @if($cat->id == $post->cat) selected @endif>{{{ $cat->name }}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('site','منبع')}}
            <select name="site" class="form-control" style="padding: 0 10px;">
                @foreach($sites as $site)
                    <option value="{{{ $site->id }}}" @if($site->id == $post->site) selected @endif>{{{ $site->name }}}</option>
                @endforeach
            </select>
        </div>

        <div class="col-lg-4 margin-20">
            {{Form::label('source','لینک منبع')}}
            {{Form::text('source',$post->source,['class'=>'form-control'])}}
        </div>

        <div class="col-lg-12 margin-20">
            <div class="col-lg-3">
                {{Form::label('file','تصویر بند انگشتی')}}
                {{Form::file('file')}}
            </div>
            <div class="col-lg-3">
                <img src="{{{ javuni_safe_url($post->thumbnail) }}}" class="thumbnail" style="width:100%">
            </div>
        </div>

        <div class="col-lg-12 margin-20">
            {{Form::submit('ذخیره تغییرات',['class'=>'btn btn-info'])}}
        </div>

    </div>
{{Form::close()}}

        <div class="btm"></div>

@endsection