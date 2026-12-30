<?php

class AdminController extends BaseController {

	public function Dashboard()
	{
		$posts = Post::orderBy('created_at','desc')->take(8)->get();
		$stats = array(
			'posts' => Post::count(),
			'categories' => Cat::count(),
			'sources' => Site::count(),
			'feeds' => Feed::count() + Wpfeed::count(),
		);
		return View::make('admin.dashboard',array('posts'=>$posts,'stats'=>$stats));
	}

	public function Setting()
	{
		return View::make('admin.setting');
	}
	public function SettingHandle()
	{
		$setting = Setting::find(1);
		$setting->title = Input::get('title');
		$setting->description = Input::get('description');
		$setting->email = Input::get('email');
		$setting->copyright = Input::get('copyright');
		if (Input::hasFile('file'))
	    {
			$validator = Validator::make(Input::all(), User::$image, User::$messages);
			if ($validator->fails())
			{
				return Redirect::back()->withErrors($validator)->withInput();
			}

			$resizer = ImageResizer::load(Input::file('file'));
			$resizer->export('uploads');
			$setting->logo = asset('/uploads/'.$resizer->getSavedFilenameWithExtension());
	    }
		$setting->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}

	// Main Menu
	public function Menu()
	{
		$links = Menu::orderBy('created_at','asc')->get();
		return View::make('admin.menu',['links'=>$links]);
	}
	public function MenuHandle()
	{
		$post = new Menu();
		$post->name = Input::get('name');
		$post->url = Input::get('url');
		$post->save();
		return Redirect::back()->with('message','لینک جدید افزوده شد.');
	}
	public function EditMenu($id)
	{
		$post = Menu::find($id);
		$post->name = Input::get('name');
		$post->url = Input::get('url');
		$post->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}
	public function DeleteMenu($id)
	{
		$post = Menu::find($id)->delete();
		return Redirect::back()->with('message','حذف شد.');
	}


	// Ads
	public function Ads()
	{
		return View::make('admin.ads');
	}
	public function AdsHandle()
	{
		$ads = Ads::find(1);
		$ads->header = Input::get('header');
		$ads->top = Input::get('top');
		$ads->bottom = Input::get('bottom');
		$ads->side_top = Input::get('side_top');
		$ads->side_bottom = Input::get('side_bottom');
		$ads->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}


	// Upload Image
	public function Upload()
	{
		return View::make('admin.upload');
	}
	public function UploadHandle()
	{
		if (Input::hasFile('file'))
	    {
		    $validator = Validator::make(Input::all(), User::$image, User::$messages);
		    if ($validator->passes()) 
		    {
		        $resizer = ImageResizer::load(Input::file('file'));
	            $resizer->export('uploads');
				return Redirect::back()->with('message','آپلود انجام شد.')->with('src',$resizer->getSavedFilenameWithExtension());
		    }
		    else
		    {
	        	return Redirect::back()->withErrors($validator)->withInput();
		    }
	    }
	    else
	    {
	    	return Redirect::back()->with('message','هیچ فایلی انتخاب نشده است.');
	    }
	}

}