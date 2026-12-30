<?php

class PageController extends BaseController {

	public function Pages()
	{
		$posts = Page::orderBy('created_at','desc')->paginate(20);
		return View::make('admin.pages',['posts'=>$posts]);
	}
	public function Add()
	{
		return View::make('admin.pages_add');
	}
	public function AddHandle()
	{
		$post = new Page();
		$post->title = Input::get('title');
		$post->description = Input::get('description');
		$post->content = Input::get('content');
		$post->save();
		return Redirect::to('/admin-panel/pages')->with('message','برگه جدید افزوده شد.');
	}
	public function Edit($id)
	{
		$post = Page::find($id);
		return View::make('admin.pages_edit',['post'=>$post]);
	}
	public function EditHandle($id)
	{
		$post = Page::find($id);
		$post->title = Input::get('title');
		$post->description = Input::get('description');
		$post->content = Input::get('content');
		$post->save();
		return Redirect::back()->with('message','تغییرات ذخیره شد.');
	}
	public function Delete($id)
	{
		$post = Page::find($id)->delete();
		return Redirect::back()->with('message','حذف شد.');
	}

}
