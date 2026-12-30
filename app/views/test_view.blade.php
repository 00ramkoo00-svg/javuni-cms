<!DOCTYPE html>
<html direction="rtl" lang="fa-IR">
<head>
	<meta charset="utf-8">
		<!-- Bootstrap -->
	<title>{{{ $demo_title }}}</title>
  	<meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="/js/jquery.js"></script>
    <script src="/js/bootstrap.rtl.min.js"></script>
	<link href="/css/bootstrap.rtl.min.css" rel="stylesheet" media="screen">
	<link rel="stylesheet" href="/css/font-awesome.min.css"> <!-- Font awesome -->
	<link rel="stylesheet" type="text/css" href="/css/style.css">
</head>
<body>

<div class="container">

	<section id="header">
		<a href="/">
			<img src="{{{ javuni_safe_url($setting->logo) }}}">
		</a>
		@if(!empty($ads->header))
			<img src="/img/468x60.jpg" class="top-ads">
		@endif
		<div class="clear"></div>
	</section>

	<section id="nav">
		<nav class="navbar navbar-inverse">
			<div class="container-fluid">
				<div class="navbar-header">
					<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>                        
					</button>
				</div>
				<div class="collapse navbar-collapse" id="myNavbar">
					<ul class="nav navbar-nav">
						@foreach($links as $link)
							<li @if(Request::url() == $link->url)) class="active" @endif><a href="{{{ javuni_safe_url($link->url) }}}">{{{ $link->name }}}</a></li>
						@endforeach
					</ul>
				</div>
			</div>
		</nav>
	</section>

	<section>
		<div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">

			<div class="post">
				<h1>
					{{{ $demo_title }}}
				</h1>
				<div class="content">
					{{ javuni_safe_html($demo_content) }}
				</div>
			</div>
		</div>
	</section>

	<section>
		<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">

			{{Form::open(['url'=>'/search'])}}
				{{Form::text('search',null,['class'=>'form-control','placeholder'=>'جستجو ...','style'=>'width:75%;float:right;margin-left:5px;'])}}
				{{Form::submit('جستجو',['class'=>'btn btn-info','style'=>'20%'])}}
			{{Form::close()}}

			@if(!empty($ads->side_top))
				<div class="panel panel-default margin-20">
					<div class="panel-heading">
						<strong>تبلیغات</strong>
					</div>
					<div class="ads">
						{{$ads->side_top}}
					</div>
					<div class="clear"></div>
				</div>
			@endif

			<div class="panel panel-default">
				<div class="panel-heading"><strong>آخرین مطالب</strong></div>
				<div class="list-group">
					@foreach($lasts as $last)
						<a href="{{{ asset('/news/'.$last->id) }}}" class="list-group-item">
							<img src="{{{ javuni_safe_url($last->thumbnail) }}}" class="side-thumb">
							{{{ $last->title }}}
							<div class="clear"></div>
						</a>
					@endforeach
				</div>
			</div>

			<div class="panel panel-default">
				<div class="panel-heading"><strong>موضوعات</strong></div>
				<div class="list-group">
					@foreach($cats as $cat)
						<a href="{{{ asset('/category/'.$cat->id) }}}" class="list-group-item">{{{ $cat->name }}}</a>
					@endforeach
				</div>
			</div>

			<div class="panel panel-default">
				<div class="panel-heading"><strong>برگه ها</strong></div>
				<div class="list-group">
					@foreach($pages as $page)
						<a href="{{{ asset('/pages/'.$page->id) }}}" class="list-group-item">{{{ $page->title }}}</a>
					@endforeach
				</div>
			</div>

			@if(!empty($ads->side_bottom))
				<div class="panel panel-default">
					<div class="panel-heading">
						<strong>تبلیغات</strong>
					</div>
					<div class="ads">
						{{$ads->side_bottom}}
					</div>
					<div class="clear"></div>
				</div>
			@endif

		</div>
	</section>
	
	<div class="clear"></div>

	<section>
		<div id="footer" class="col-lg-12">
			{{ javuni_safe_html($setting->copyright) }}
		</div>
	</section>

</div>

</body>
</html>