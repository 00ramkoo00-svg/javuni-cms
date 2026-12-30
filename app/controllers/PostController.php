<?php

class PostController extends BaseController {

	public function Posts()
	{
		$posts = Post::orderBy('created_at','desc')->paginate(20);
		$cats = Cat::orderBy('created_at','asc')->get();
		$sites = Site::orderBy('created_at','asc')->get();
		$query = '';
		$category = '';
		$source = '';
		return View::make('admin.posts',['posts'=>$posts,'cats'=>$cats,'sites'=>$sites,'query'=>$query,'category'=>$category,'source'=>$source]);
	}
	public function PostsHandle()
	{
		$query = Input::get('search');
		$query = is_string($query) ? trim($query) : '';
		$category = (int) Input::get('cat', 0);
		$source = (int) Input::get('site', 0);

		if ($query === '')
		{
			$query = '__all__';
		}

		return Redirect::to('/admin-panel/posts/search/'.$category.'/'.$source.'/'.rawurlencode($query));
	}
	public function PostsSearch($cat,$site,$query)
	{
		$query = $query;
		$category = $cat;
		$source = $site;
		if($query == '__all__')
		{
			if($category != 0)
			{
				if($source != 0)
				{
					$posts = Post::where('cat',$category)->where('site',$source)->paginate(20);
				}
				else
				{
					$posts = Post::where('cat',$category)->paginate(20);
				}
			}
			else
			{
				if($source != 0)
				{
					$posts = Post::where('site',$source)->paginate(20);
				}
				else
				{
					$posts = Post::orderBy('created_at','desc')->paginate(20);
				}
			}
			$cats = Cat::orderBy('created_at','asc')->get();
			$sites = Site::orderBy('created_at','asc')->get();
		}
		else
		{
			if($category != 0)
			{
				if($source != 0)
				{
					$posts = Post::where('cat',$category)->where('site',$source)->where('title', 'LIKE', '%'. $query .'%')->paginate(20);
				}
				else
				{
					$posts = Post::where('cat',$category)->where('title', 'LIKE', '%'. $query .'%')->paginate(20);
				}
			}
			else
			{
				if($source != 0)
				{
					$posts = Post::where('site',$source)->where('title', 'LIKE', '%'. $query .'%')->paginate(20);
				}
				else
				{
					$posts = Post::where('title', 'LIKE', '%'. $query .'%')->paginate(20);
				}
			}
			$cats = Cat::orderBy('created_at','asc')->get();
			$sites = Site::orderBy('created_at','asc')->get();
		}
		$displayQuery = $query == '__all__' ? '' : $query;
		return View::make('admin.posts',['posts'=>$posts,'cats'=>$cats,'sites'=>$sites,'category'=>$category,'source'=>$source,'query'=>$displayQuery]);
	}
	public function Add()
	{
		$cats = Cat::orderBy('created_at','desc')->get();
		$sites = Site::orderBy('created_at','desc')->get();
		return View::make('admin.posts_add',['cats'=>$cats,'sites'=>$sites]);
	}
	public function AddHandle()
	{
		if (Input::hasFile('file'))
		{
			$validator = Validator::make(Input::all(), User::$image, User::$messages);
			if ($validator->fails())
			{
				return Redirect::back()->withErrors($validator)->withInput();
			}
		}

		$post = new Post();
		$post->title = Input::get('title');
		$post->content = Input::get('content');
		$post->description = Input::get('description');
		if (Input::hasFile('file'))
	    {
	        $resizer = ImageResizer::load(Input::file('file'));
            $resizer->autocrop(1.3, 1)->resizeWidth(200)->export('uploads');

			$post->thumbnail = asset('/uploads/'.$resizer->getSavedFilenameWithExtension());
	    }
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->source = Input::get('source');
		$post->save();

		if(Input::has('tag'))
		{
			$mytags = Input::get('tag');
			$tags = explode(',', $mytags);

			foreach($tags as $tag)
			{
				if($tag != '')
				{
					$uniquetag = Tag::where('name',$tag)->get();
					if($uniquetag->count() == 0)
					{
						$newtag = new Tag();
						$newtag->name = $tag;
						$newtag->save();

						$tagrel = new Posttag();
						$tagrel->post_id = $post->id;
						$tagrel->tag_id = $newtag->id;
						$tagrel->save();
					}
					else
					{
						$uniquetag = Tag::where('name',$tag)->first();
						$tagrel = new Posttag();
						$tagrel->post_id = $post->id;
						$tagrel->tag_id = $uniquetag->id;
						$tagrel->save();
					}
				}
			}
		}

        $rel = new Pcat();
        $rel->cat_id = Input::get('cat');
        $rel->post_id = $post->id;
        $rel->save();
        
        $first = Post::orderBy('created_at','asc')->first();

        $archive = new Archive();
        $archive->id = $first->id;
        $archive->title = $first->title;
        $archive->description = $first->description;
        $archive->content = $first->content;
        $archive->thumbnail = $first->thumbnail;
        $archive->source = $first->source;
        $archive->cat = $first->cat;
        $archive->site = $first->site;
        $archive->views = $first->views;
        $archive->created_at = $first->created_at;
        $archive->save();

        $catrels = Pcat::where('post_id',$first->id)->delete();
        $tagrels = Posttag::where('post_id',$first->id)->delete();
        $first->delete();
		return Redirect::to('/admin-panel/posts')->with('message','نوشته جدید افزوده شد.');
	}
	public function Edit($id)
	{
		$post = Post::find($id);
		if (!$post)
		{
			return Redirect::to('/admin-panel/posts')->with('message','نوشته مورد نظر پیدا نشد.');
		}

		$cats = Cat::orderBy('created_at','desc')->get();
		$sites = Site::orderBy('created_at','desc')->get();
		return View::make('admin.posts_edit',['post'=>$post,'cats'=>$cats,'sites'=>$sites]);
	}
	public function EditHandle($id)
	{
		$post = Post::find($id);
		if (!$post)
		{
			return Redirect::to('/admin-panel/posts')->with('message','نوشته مورد نظر پیدا نشد.');
		}

		if (Input::hasFile('file'))
		{
			$validator = Validator::make(Input::all(), User::$image, User::$messages);
			if ($validator->fails())
			{
				return Redirect::back()->withErrors($validator)->withInput();
			}
		}

		$post->title = Input::get('title');
		$post->content = Input::get('content');
		$post->description = Input::get('description');
		if (Input::hasFile('file'))
	    {
	        $resizer = ImageResizer::load(Input::file('file'));
            $resizer->autocrop(1.3, 1)->resizeWidth(200)->export('uploads');

			$post->thumbnail = asset('/uploads/'.$resizer->getSavedFilenameWithExtension());
	    }
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->source = Input::get('source');
		$post->save();

		Pcat::where('post_id',$id)->delete();
		$categoryRelation = new Pcat();
		$categoryRelation->cat_id = $post->cat;
		$categoryRelation->post_id = $post->id;
		$categoryRelation->save();

		$tagrels = Posttag::where('post_id',$id)->delete();
		if(Input::has('tag'))
		{
			$mytags = Input::get('tag');
			$tags = explode(',', $mytags);
			foreach($tags as $tag)
			{
				if($tag != '')
				{
					$uniquetag = Tag::where('name',$tag)->get();
					if($uniquetag->count() == 0)
					{
						$newtag = new Tag();
						$newtag->name = $tag;
						$newtag->save();

						$tagrel = new Posttag();
						$tagrel->post_id = $post->id;
						$tagrel->tag_id = $newtag->id;
						$tagrel->save();
					}
					else
					{
						$uniquetag = Tag::where('name',$tag)->first();
						$tagrel = new Posttag();
						$tagrel->post_id = $post->id;
						$tagrel->tag_id = $uniquetag->id;
						$tagrel->save();
					}
				}
			}
		}
		return Redirect::back()->with('message','نوشته جدید افزوده شد.');
	}
	public function Delete($id)
	{
		$post = Post::find($id)->delete();
		$catrels = Pcat::where('post_id',$id)->delete();
		$tagrels = Posttag::where('post_id',$id)->delete();
		return Redirect::back()->with('message','حذف شد.');
	}
}