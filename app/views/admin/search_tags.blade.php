@extends('layout.admin')
@section('page_title')
@parent
جستجو ها
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            جستجو ها
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-search"></i> جستجو ها
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">

    {{Form::open()}}
        <div class="col-md-4">
            {{Form::label('query','تگ ها (با ویرگول "،" جدا کنید.')}}
            {{Form::textarea('query',null,['class'=>'form-control'])}}
            {{Form::submit('افزودن',['class'=>'btn btn-primary margin-20'])}}
        </div>
    {{Form::close()}}
    <div class="clear"></div>
    <div class="col-lg-6 margin-20">
        @if($posts->count() > 0)
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>عنوان</th>
                        <th style="width:20%;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td>{{{ $post->query }}}</td>
                            <td>
                                <a href="/search/{{{ $post->query }}}" class="btn btn-success btn-xs" target="_blank">نمایش</a>
                                {{Form::open(['url'=>'/admin-panel/search-tags/delete/'.$post->id,'style'=>'display:inline;'])}}
                                    {{Form::submit('حذف',['class'=>'btn btn-danger btn-xs'])}}
                                {{Form::close()}}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$posts->links()}}
        @else
            <div class="alert alert-info">
              موردی یافت نشد
            </div>
        @endif
    </div>
</div>
<!-- /.row -->
        <div class="btm"></div>

@endsection