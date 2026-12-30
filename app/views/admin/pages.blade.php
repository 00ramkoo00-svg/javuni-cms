@extends('layout.admin')
@section('page_title')
@parent
برگه ها
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            برگه ها
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-list"></i> برگه ها
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
	<a href="/admin-panel/pages/add" class="btn btn-info" style="margin-bottom:20px;margin-right:15px;">افزودن نوشته جدید</a>
	<div class="col-lg-12 margin-20">

		@if($posts->count() > 0)
	        <table class="table table-bordered table-hover table-striped">
	            <thead>
	                <tr>
	                    <th>عنوان</th>
	                    <th></th>
	                </tr>
	            </thead>
	            <tbody>
		            @foreach($posts as $post)
		                <tr>
		                    <td>{{{ $post->title }}}</td>
		                    <td>
		                    	<a href="/pages/{{{ $post->id }}}" class="btn btn-info btn-xs" target="_blank">نمایش</a>
		                    	<a href="/admin-panel/pages/edit/{{{ $post->id }}}" class="btn btn-info btn-xs">ویرایش</a>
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
												{{Form::open(['url'=>'/admin-panel/pages/delete/'.$post->id,'style'=>'display:inline;'])}}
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