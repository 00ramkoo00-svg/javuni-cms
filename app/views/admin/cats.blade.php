@extends('layout.admin')
@section('page_title')
@parent
دسته بندی
@endsection
@section('content')


<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">
            دسته بندی
        </h1>
        <ol class="breadcrumb">
            <li>
                <i class="fa fa-dashboard"></i>  <a href="/admin-panel">داشبورد</a>
            </li>
            <li class="active">
                <i class="fa fa-sitemap"></i> دسته بندی
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row margin-20">
	<div class="col-lg-6">
		@if($cats->count() >0)
	        <table class="table table-bordered table-hover table-striped">
	            <tbody>
	            	@foreach($cats as $cat)
		            	<tr>
		            		<td>{{{ $cat->name }}}</td>
		            		<td>
		            			<a href="/category/{{{ $cat->id }}}" class="btn btn-xs btn-info" target="_blank">نمایش</a>
		            			<a href="" class="btn btn-xs btn-info" data-toggle="modal" data-target="#edit{{{ $cat->id }}}">ویرایش</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="edit{{{ $cat->id }}}" role="dialog">
									<div class="modal-dialog">
										<div class="modal-content">
											{{Form::open(['url'=>'/admin-panel/cats/edit/'.$cat->id])}}
												<div class="modal-header">
													<button type="button" class="close" data-dismiss="modal">&times;</button>
													<h4 class="modal-title">ویرایش: {{{ $cat->name }}}</h4>
												</div>
												<div class="modal-body">
													<p>
														{{Form::label('name','نام دسته')}}
														{{Form::text('name',$cat->name,['class'=>'form-control'])}}
														{{Form::label('description','توضیحات کوتاه',['class'=>'margin-20'])}}
														{{Form::textarea('description',$cat->description,['class'=>'form-control','rows'=>'4'])}}
														{{Form::label('index','نمایش مطالب این دسته در صفحه اصلی',['class'=>'margin-20'])}}
														<select name="index" class="form-control" style="padding:0;">
															<option value="0"@if($cat->index == 0) selected @endif>خیر</option>
															<option value="1"@if($cat->index == 1) selected @endif>بله</option>
														</select>
														{{Form::label('sort','ترتیب قرار گرفتن در صفحه اصلی',['class'=>'margin-20'])}}
														{{Form::text('sort',$cat->sort,['class'=>'form-control'])}}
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
		            			<a href="" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#delete{{{ $cat->id }}}">حذف</a>
		                    	<!-- Modal -->
								<div class="modal fade" id="delete{{{ $cat->id }}}" role="dialog">
									<div class="modal-dialog modal-sm">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
												<h4 class="modal-title">هشدار!</h4>
											</div>
											<div class="modal-body">
												<p style="color: red;text-align:center;">
													"{{{ $cat->name }}}" حذف شود؟؟
													<br />
													در صورت حذف این دسته تمامی مطالب به دسته <?php $other = Cat::find(1); echo $other->name; ?> منتقل می شود.
												</p>
											</div>
											<div class="modal-footer">
												<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">انصراف</button>
												{{Form::open(['url'=>'/admin-panel/cats/delete/'.$cat->id,'style'=>'display:inline;'])}}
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
		<h4><i class="fa fa-edit"></i> افزودن دسته جدید</h4>
		{{Form::open()}}
			{{Form::label('name','نام دسته')}}
			{{Form::text('name',null,['class'=>'form-control'])}}
			{{Form::label('description','توضیحات کوتاه',['class'=>'margin-20'])}}
			{{Form::textarea('description',null,['class'=>'form-control','rows'=>'4'])}}
			{{Form::label('index','نمایش مطالب این دسته در صفحه اصلی',['class'=>'margin-20'])}}
			<select name="index" class="form-control" style="padding:0;">
				<option value="0">خیر</option>
				<option value="1">بله</option>
			</select>
			{{Form::label('sort','ترتیب قرار گرفتن در صفحه اصلی',['class'=>'margin-20'])}}
			{{Form::text('sort',null,['class'=>'form-control'])}}
			{{Form::submit('افزودن',['class'=>'btn btn-info btn-block margin-20'])}}
		{{Form::close()}}
	</div>

</div>

        <div class="btm"></div>

@endsection