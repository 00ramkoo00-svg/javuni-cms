@extends('layout.admin')
@section('page_title')
@parent
فید ها
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            فید ها
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-rss"></i> فید ها
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">

	<div class="col-md-12">
	    <div class="alert alert-warning">
	      توجه: 
	      قبل از افزودن فید جدید حتما آن را تست کنید.
	      <a href="/admin-panel/feeds/test" class="btn btn-warning btn-sm">تست فید</a>
	      {{Form::open(['url'=>'/refresh','style'=>'display:inline;'])}}
	      	{{Form::submit('بروزرسانی فیدها',['class'=>'btn btn-primary btn-sm'])}}
	      {{Form::close()}}
	    </div>
	</div>

	{{Form::open()}}
		<div class="col-md-12">
			<div class="col-md-3">
				{{Form::label('url','آدرس فید')}}
				{{Form::text('url',null,['class'=>'form-control'])}}
			</div>
			<div class="col-md-3">
				{{Form::label('cat','دسته')}}
				<select name="cat" class="form-control" style="padding:0;">
					@foreach($cats as $cat)
						<option value="{{{ $cat->id }}}">{{{ $cat->name }}}</option>
					@endforeach
				</select>
			</div>
			<div class="col-md-3">
				{{Form::label('site','منبع')}}
				<select name="site" class="form-control" style="padding:0;">
					@foreach($sites as $site)
						<option value="{{{ $site->id }}}">{{{ $site->name }}}</option>
					@endforeach
				</select>
			</div>
			<div class="col-md-3">
				{{Form::submit('افزودن',['class'=>'btn btn-info','style'=>'margin-top:25px;'])}}
			</div>
		</div>
	{{Form::close()}}
	
	<div class="col-lg-12 margin-20">
		@if($posts->count() > 0)
	        <table class="table table-bordered table-hover table-striped margin-20">
	            <thead>
	                <tr>
	                    <th>آدرس</th>
	                    <th>دسته</th>
	                    <th>منبع</th>
	                    <th></th>
	                </tr>
	            </thead>
	            <tbody>
		            @foreach($posts as $post)
		                <tr>
		                    <td>{{{ $post->url }}}</td>
		                    <td>
		                    	<?php $cat = Cat::find($post->cat); if (!$cat) $cat = Cat::find(1); ?>
	                    		<a href="/category/{{{ $cat->id }}}" target="_blank">{{{ $cat->name }}}</a>
		                    </td>
		                    <td>
		                    	<?php $site = Site::find($post->site); if (!$site) $site = Site::find(1); ?>
	                    		<a href="/source/{{{ $site->id }}}" target="_blank">{{{ $site->name }}}</a>
		                    </td>
		                    <td>
		                    	<a class="btn btn-info btn-xs" data-toggle="modal" data-target="#edit{{{ $post->id }}}">ویرایش</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="edit{{{ $post->id }}}" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
										{{Form::open(['url'=>'/admin-panel/feeds/edit/'.$post->id])}}
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
												<h4 class="modal-title">ویرایش فید</h4>
											</div>
											<div class="modal-body">
												<p>
													{{Form::label('url','آدرس فید')}}
													{{Form::text('url',$post->url,['class'=>'form-control'])}}
													<br />
													{{Form::label('cat','دسته')}}
													<select name="cat" class="form-control" style="padding:0;">
														@foreach($cats as $cat)
															<option value="{{{ $cat->id }}}" @if($cat->id == $post->cat) selected @endif>{{{ $cat->name }}}</option>
														@endforeach
													</select>
													<br />
													{{Form::label('site','منبع')}}
													<select name="site" class="form-control" style="padding:0;">
														@foreach($sites as $site)
															<option value="{{{ $site->id }}}" @if($site->id == $post->site) selected @endif>{{{ $site->name }}}</option>
														@endforeach
													</select>
												</p>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">انصراف</button>
												{{Form::submit('ذخیره تغییرات',['class'=>'btn btn-info'])}}
											</div>
										{{Form::close()}}
										</div>
									</div>
								</div>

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
												{{Form::open(['url'=>'/admin-panel/feeds/delete/'.$post->id,'style'=>'display:inline;'])}}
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