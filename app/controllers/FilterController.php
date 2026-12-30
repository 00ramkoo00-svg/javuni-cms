<?php

class FilterController extends BaseController {


	public function Filters()
	{
		$posts = Filt::orderBy('created_at','desc')->paginate(20);
		return View::make('admin.filters',['posts'=>$posts]);
	}

    public function Add()
    {
    	$tags = explode('،',Input::get('query'));
    	foreach($tags as $tag)
    	{
	        $check = Filt::where('query',$tag)->count();
	        if($check == 0)
	        {
	            $post = new Filt();
	            $post->query = $tag;
	            $post->save();
	        }
    	}
        return Redirect::back()->with('message','انجام شد.');
    }
    public function Delete($id)
    {
        $post = Filt::find($id)->delete();
        return Redirect::back()->with('message','حذف شد.');
    }

}