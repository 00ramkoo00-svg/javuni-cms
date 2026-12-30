<?php

class SearchController extends BaseController {

    public function Tags()
    {
        $posts = Sear::orderBy('created_at','desc')->paginate(20);
        return View::make('admin.search_tags',['posts'=>$posts]);
    }
    public function TagsHandle()
    {
    	$tags = explode('،',Input::get('query'));
    	foreach($tags as $tag)
    	{
	    	$query = str_replace(' ','-',$tag);
	        $check = Sear::where('query',$query)->count();
	        if($check == 0)
	        {
	            $post = new Sear();
	            $post->query = $query;
	            $post->save();
	        }
    	}
        return Redirect::back()->with('message','انجام شد.');
    }
    public function DelTags($id)
    {
        $post = Sear::find($id)->delete();
        return Redirect::back()->with('message','حذف شد.');
    }

}
