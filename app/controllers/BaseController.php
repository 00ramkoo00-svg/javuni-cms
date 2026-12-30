<?php

class BaseController extends Controller {

	/**
	 * Setup the layout used by the controller.
	 *
	 * @return void
	 */
	protected function setupLayout()
	{
		if ( ! is_null($this->layout))
		{
			$this->layout = View::make($this->layout);
		}
	}

    public function __construct() 
    { 
    	date_default_timezone_set("Asia/Tehran"); 
    	$setting = Setting::find(1);
		$lasts = Post::orderBy('created_at','desc')->take(20)->get();
		$links = Menu::orderBy('created_at','asc')->get();
		$ads = Ads::find(1);
		// $today = date("Y-m-d", strtotime("now"));
		// $next_week = date("Y-m-d", strtotime("-1 week"));
		// $next_month = date("Y-m-d", strtotime("-1 month"));
		// $pup_todays = Post::orderBy('views','desc')->take(10000)->where('created_at','>=',$today)->take(10)->get();
		// $pup_weeks = Post::orderBy('views','desc')->take(10000)->where('created_at','>=',$next_week)->take(10)->get();
		// $pup_months = Post::orderBy('views','desc')->take(10000)->where('created_at','>=',$next_month)->take(10)->get();
		$pages = Page::orderBy('created_at','desc')->get();
        View::share([
        	'setting'=>$setting,
        	'lasts'=>$lasts,
        	'links'=>$links,
        	'ads'=>$ads,
        	'pages'=>$pages,
        	]);
    }
}
