<?php

class SiteController extends BaseController {

	public function Sites()
	{
		$cats = Site::orderBy('created_at','desc')->get();
		return View::make('admin.sites',['cats'=>$cats]);
	}
	public function SitesHandle()
	{
		$cat = new Site();
		$cat->name = Input::get('name');
		$cat->description = Input::get('description');
		$cat->save();
		return Redirect::back()->with('message','منبع جدید افزوده شد.');
	}
	public function EditSites($id)
	{
		$cat = Site::find($id);
		$cat->name = Input::get('name');
		$cat->description = Input::get('description');
		$cat->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}
	public function DeleteSites($id)
	{
		if($id != 1)
		{
			$posts = Post::where('site',$id)->get();
			foreach($posts as $post)
			{
				$post->site = 1;
				$post->save();
			}
			$site = Site::find($id)->delete();
			return Redirect::back()->with('message','منبع مورد نظر حذف شد.');
		}
		else
		{
			return Redirect::back()->with('message','این منبع را نمی توانید حذف کنید.');
		}
	}
}