@extends('layout.admin')
@section('page_title')
@parent
منو اصلی
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            منو اصلی
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-list"></i> منو اصلی
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row margin-20">
	<div class="col-lg-6">
		@if($links->count() >0)
	        <table class="table table-bordered table-hover table-striped">
	            <tbody>
	            	@foreach($links as $link)
		            	<tr>
		            		<td>{{{ $link->name }}}</td>
		            		<td>
		            			<a href="{{{ javuni_safe_url($link->url) }}}" class="btn btn-xs btn-info" target="_blank">نمایش</a>
		            			<a href="" class="btn btn-xs btn-info" data-toggle="modal" data-target="#edit{{{ $link->id }}}">ویرایش</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="edit{{{ $link->id }}}" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											{{Form::open(['url'=>'/admin-panel/menu/edit/'.$link->id])}}
												<div class="modal-header">
													<button type="button" class="close" data-dismiss="modal">&times;</button>
													<h4 class="modal-title">ویرایش: {{{ $link->name }}}</h4>
												</div>
												<div class="modal-body">
													<p>
														{{Form::label('name','نام لینک')}}
														{{Form::text('name',$link->name,['class'=>'form-control'])}}
														{{Form::label('url','آدرس',['class'=>'margin-20'])}}
														{{Form::text('url',$link->url,['class'=>'form-control'])}}
													</p>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">انصراف</button>
													{{Form::submit('اعمال تغییرات',['class'=>'btn btn-info btn-sm'])}}
												</div>
											</div>
										{{Form::close()}}
									</div>
								</div>
		            			<a href="" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#delete{{{ $link->id }}}">حذف</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="delete{{{ $link->id }}}" role="dialog">
									<div class="modal-dialog modal-sm">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
												<h4 class="modal-title">هشدار!</h4>
											</div>
											<div class="modal-body">
												<p style="color: red;">"{{{ $link->name }}}" حذف شود؟؟</p>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">انصراف</button>
												{{Form::open(['url'=>'/admin-panel/menu/delete/'.$link->id,'style'=>'display:inline;'])}}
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
	    @else
            <div class="alert alert-info">
              موردی یافت نشد.
            </div>
	    @endif
	</div>

	<div class="col-lg-4">
		<h4><i class="fa fa-edit"></i> افزودن لینک جدید</h4>
		{{Form::open()}}
			{{Form::label('name','نام لینک')}}
			{{Form::text('name',null,['class'=>'form-control'])}}
			{{Form::label('url','آدرس',['class'=>'margin-20'])}}
			{{Form::text('url',null,['class'=>'form-control'])}}
			{{Form::submit('افزودن',['class'=>'btn btn-info btn-block margin-20'])}}
		{{Form::close()}}
	</div>

</div>

        <div class="btm"></div>

@endsection