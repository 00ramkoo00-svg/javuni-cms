<?php

class ArchiveController extends BaseController {

	public function Archive()
	{
		$posts = Archive::orderBy('created_at','desc')->paginate(20);
		$query = '';
		return View::make('admin.archive',['posts'=>$posts,'query'=>$query]);
	}
	public function ArchiveHandle()
	{
		$query = Input::get('search');
		if (!is_string($query) || trim($query) === '')
		{
			return Redirect::to('/admin-panel/archive');
		}

		return Redirect::to('/admin-panel/archive/search/'.rawurlencode(trim($query)));
	}
	public function ArchiveSearch($query)
	{
		$query = $query;
		$posts = Archive::where('title', 'LIKE', '%'. $query .'%')->paginate(20);
		return View::make('admin.archive',['posts'=>$posts,'query'=>$query]);
	}
	public function Delete($id)
	{
		$post = Archive::find($id)->delete();
		return Redirect::back()->with('message','حذف شد.');
	}
}