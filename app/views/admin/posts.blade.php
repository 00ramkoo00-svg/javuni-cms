@extends('layout.admin')
@section('page_title')
@parent
نوشته ها
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            نوشته ها
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-list"></i> نوشته ها
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
		<a href="/admin-panel/posts/add" class="btn btn-info" style="margin-bottom:20px;margin-right:15px;">افزودن نوشته جدید</a>

		<div class="clear"></div>
		{{Form::open(['url'=>'/admin-panel/posts'])}}
			<div class="col-md-3">
				{{Form::text('search',$query,['class'=>'form-control','placeholder'=>'جستجو در عنوان'])}}
			</div>
			<div class="col-md-3">
				<select name="cat" class="form-control" style="padding:0;">
					<option value="0">همه ی دسته ها</option>
					@foreach($cats as $cat)
						<option value="{{{ $cat->id }}}" @if($cat->id == $category) selected @endif>{{{ $cat->name }}}</option>
					@endforeach
				</select>
			</div>
			<div class="col-md-3">
				<select name="site" class="form-control" style="padding:0;">
					<option value="0">همه ی منابع</option>
					@foreach($sites as $site)
						<option value="{{{ $site->id }}}" @if($site->id == $source) selected @endif>{{{ $site->name }}}</option>
					@endforeach
				</select>
			</div>
			<div class="col-md-3">
				{{Form::submit('جستجو',['class'=>'btn btn-default'])}}
			</div>
		{{Form::close()}}
	<div class="col-lg-12 margin-20">

		@if($posts->count() > 0)
	        <table class="table table-bordered table-hover table-striped">
	            <thead>
	                <tr>
	                    <th style="width:50%;">عنوان</th>
	                    <th>دسته</th>
	                    <th>منبع</th>
	                    <th></th>
	                </tr>
	            </thead>
	            <tbody>
		            @foreach($posts as $post)
		                <tr>
		                    <td>{{{ $post->title }}}</td>
		                    <td>
		                    	<?php $cat = Cat::find($post->cat); if (!$cat) $cat = Cat::find(1); ?>
	                    		<a href="/category/{{{ $cat->id }}}" target="_blank">{{{ $cat->name }}}</a>
		                    </td>
		                    <td>
		                    	<?php $site = Site::find($post->site); if (!$site) $site = Site::find(1); ?>
	                    		<a href="/source/{{{ $site->id }}}" target="_blank">{{{ $site->name }}}</a>
		                    </td>
		                    <td>
		                    	<a href="/news/{{{ $post->id }}}" class="btn btn-info btn-xs" target="_blank">نمایش</a>
		                    	<a href="/admin-panel/posts/edit/{{{ $post->id }}}" class="btn btn-info btn-xs">ویرایش</a>
		                    	<a href="" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#myModal{{{ $post->id }}}">حذف</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="myModal{{{ $post->id }}}" role="dialog">
									<div class="modal-dialog modal-sm">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
												<h4 class="modal-title">هشدار!</h4>
											</div>
											<div class="modal-body">
												<p style="color: red;">"{{{ $post->title }}}" حذف شود؟؟</p>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">انصراف</button>
												{{Form::open(['url'=>'/admin-panel/posts/delete/'.$post->id,'style'=>'display:inline;'])}}
													{{Form::submit('تایید',['class'=>'btn btn-danger btn-sm'])}}
												{{Form::close()}}
											</div>
										</div>
									</div>
								</div>
		                    </td>
		                </tr>
	                @endforeach
	            </tbody>
	        </table>
	        {{$posts->links()}}
	    @else
            <div class="alert alert-info">
              هیچ مطلبی جهت نمایش موجود نیست
            </div>
	    @endif
	</div>
</div>
<!-- /.row -->
        <div class="btm"></div>

@endsection