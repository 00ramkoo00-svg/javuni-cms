<?php

class HomeController extends BaseController {
    

    public function Index()
    {
        $categs = Cat::where('index','1')->orderBy('sort','asc')->get();
        $cats = Cat::orderBy('created_at','asc')->get();

        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }

                @$explodes = explode(' ', $query);

                $abc = 0;
                foreach($explodes as $explode)
                {
                    $filter = Filt::where('query',$explode)->count();
                    if($filter > 0)
                    {
                        $abc = 1;
                    }
                }
                if($abc == 0)
                {
                    @$tag = str_replace(' ','-',$query);
                    @$check = Sear::where('query',$tag)->count();
                    if($check == 0 )
                    {
                        @$search = new Sear();
                        @$search->query = $tag;
                        @$search->save();
                    }
                }
            }
        }
        return View::make('index',['categs'=>$categs,'cats'=>$cats]);
    }
    public function Search()
    {
        $query = Input::get('search');
        if (!is_string($query))
        {
            return Redirect::to('/');
        }

        $query = trim($query);
        if ($query === '')
        {
            return Redirect::to('/');
        }

        // $posts = Post::where('title', 'LIKE', '%'. $query .'%')->orWhere('content', 'LIKE', '%'. $query .'%')->paginate(20);
        // $posts = DB::table('posts')->where(function($result) use($query)
        // {
        //     $result->where('title', 'LIKE', '%'. $query .'%')->orWhere('content', 'LIKE', '%'. $query .'%');
        // })->paginate(20);
        // $cats = Cat::orderBy('created_at','asc')->get();
        return Redirect::to('/search/'.rawurlencode(str_replace(' ','-',$query)));
    }
    public function SearchResult($query)
    {
        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
            }
        }


        $searchText = trim(str_replace('-',' ',$query));
        if ($searchText === '')
        {
            return Redirect::to('/');
        }

        $explodes = preg_split('/\s+/', $searchText);
        $terms = $explodes;
        $firstTerm = array_shift($terms);
        $posts = Post::where(function($result) use ($firstTerm)
        {
            $result->where('title', 'LIKE', '%'.$firstTerm.'%')
                   ->orWhere('content', 'LIKE', '%'.$firstTerm.'%');
        });
        foreach ($terms as $explode)
        {
            $posts = $posts->where(function($result) use ($explode)
            {
                $result->where('title', 'LIKE', '%'.$explode.'%')
                       ->orWhere('content', 'LIKE', '%'.$explode.'%');
            });
        }
        $posts = $posts->orderBy('created_at','desc')->paginate(20);


        $cats = Cat::orderBy('created_at','asc')->get();

        $explodes = preg_split('/\s+/', $searchText);
        $abc = 0;
        foreach($explodes as $explode)
        {
            $filter = Filt::where('query',$explode)->count();
            if($filter > 0)
            {
                $abc = 1;
            }
        }
        if($abc == 0)
        {
            $tag = str_replace(' ','-',$searchText);
            $check = Sear::where('query',$tag)->count();
            if($check == 0 )
            {
                $search = new Sear();
                $search->query = $tag;
                $search->save();
            }
        }
        return View::make('search',['posts'=>$posts,'query'=>$query,'cats'=>$cats]);
    }
    public function Single($id)
    {
        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                if(!empty($query))
                {
                    $explodes = explode(' ', $query);
                    $abc = 0;
                    foreach($explodes as $explode)
                    {
                        $filter = Filt::where('query',$explode)->count();
                        if($filter > 0)
                        {
                            $abc = 1;
                        }
                    }
                    if($abc == 0)
                    {
                        $tag = str_replace(' ','-',$query);
                        $check = Sear::where('query',$tag)->count();
                        if($check == 0 )
                        {
                            $search = new Sear();
                            $search->query = $tag;
                            $search->save();
                        }
                    }
                }
            }
        }

        $post = Post::find($id);
        if(isset($post))
        {
            $category = $this->FindCategoryOrDefault($post->cat, $post->id);
            $site = $this->FindSiteOrDefault($post->site, $post->id);
            $cats = Cat::orderBy('created_at','asc')->get();
            $relateds = $category->posts()->orderBy('created_at','desc')->take(4)->get();
            $post->views++;
            $post->save();

            $tags = $post->tags;

            $archive = 1;
            return View::make('single',['post'=>$post,'category'=>$category,'site'=>$site,'cats'=>$cats,'relateds'=>$relateds,'tags'=>$tags,'archive'=>$archive]);
        }
        else
        {
            $post = Archive::find($id);
            if(isset($post))
            {
                $category = $this->FindCategoryOrDefault($post->cat, $post->id);
                $site = $this->FindSiteOrDefault($post->site, $post->id);
                $cats = Cat::orderBy('created_at','asc')->get();
                $relateds = $category->posts()->orderBy('created_at','desc')->take(4)->get();
                $post->views++;
                $post->save();
                $archive = 0;
                $tags = array();
                return View::make('single',['post'=>$post,'category'=>$category,'site'=>$site,'cats'=>$cats,'relateds'=>$relateds,'tags'=>$tags,'archive'=>$archive]);
            }
            else
            {
                return Redirect::to('/');
            }
        }
    }
    public function Category($id)
    {
        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                if(!empty($query))
                {
                    $explodes = explode(' ', $query);
                    $abc = 0;
                    foreach($explodes as $explode)
                    {
                        $filter = Filt::where('query',$explode)->count();
                        if($filter > 0)
                        {
                            $abc = 1;
                        }
                    }
                    if($abc == 0)
                    {
                        $tag = str_replace(' ','-',$query);
                        $check = Sear::where('query',$tag)->count();
                        if($check == 0 )
                        {
                            $search = new Sear();
                            $search->query = $tag;
                            $search->save();
                        }
                    }
                }
            }
        }

        $category = Cat::find($id);
        if(isset($category))
        {
            $posts = Post::where('cat',$category->id)->orderBy('created_at','desc')->paginate(20);
            $cats = Cat::orderBy('created_at','asc')->get();
            return View::make('category',['category'=>$category,'posts'=>$posts,'cats'=>$cats]);
        }
        else
        {
            return Redirect::to('/');
        }
    }
    public function Source($id)
    {
        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                if(!empty($query))
                {
                    $explodes = explode(' ', $query);
                    $abc = 0;
                    foreach($explodes as $explode)
                    {
                        $filter = Filt::where('query',$explode)->count();
                        if($filter > 0)
                        {
                            $abc = 1;
                        }
                    }
                    if($abc == 0)
                    {
                        $tag = str_replace(' ','-',$query);
                        $check = Sear::where('query',$tag)->count();
                        if($check == 0 )
                        {
                            $search = new Sear();
                            $search->query = $tag;
                            $search->save();
                        }
                    }
                }
            }
        }

        $category = Site::find($id);
        if(isset($category))
        {
            $posts = Post::where('site',$id)->paginate(20);
            $cats = Cat::orderBy('created_at','asc')->get();
            return View::make('category',['category'=>$category,'posts'=>$posts,'cats'=>$cats]);
        }
        else
        {
            return Redirect::to('/');
        }
    }
    public function Pages($id)
    {
        $post = Page::find($id);
        if(isset($post))
        {
            $cats = Cat::orderBy('created_at','asc')->get();
            return View::make('page',['post'=>$post,'cats'=>$cats]);
        }

        else
        {
            return Redirect::to('/');
        }
    }

    private function FindCategoryOrDefault($categoryId, $postId)
    {
        $category = Cat::find($categoryId);
        if (isset($category)) {
            return $category;
        }

        Log::warning('Post category was not found; using the default category.', array(
            'post_id' => $postId,
            'category_id' => $categoryId,
        ));

        return Cat::find(1);
    }

    private function FindSiteOrDefault($siteId, $postId)
    {
        $site = Site::find($siteId);
        if (isset($site)) {
            return $site;
        }

        Log::warning('Post site was not found; using the default site.', array(
            'post_id' => $postId,
            'site_id' => $siteId,
        ));

        return Site::find(1);
    }

    public function Tag($id,$name)
    {
        @$refer = $_SERVER['HTTP_REFERER'];
        if(!empty($refer))
        {
            @$substr1 = substr($refer,0,22);
            @$substr2 = substr($refer,0,18);
            if($substr1 == 'http://www.google.com/' or $substr2 == 'http://google.com/')
            {
                @$str2 = explode('?q=', $refer);
                if(!empty($str2[1]))
                {
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                else
                {
                    @$str2 = explode('#q=', $refer);
                    @$str3 = explode('&', $str2[1]);
                    if(!empty($str3[0]))
                    {
                        @$query = urldecode($str3[0]);
                    }
                }
                if(!empty($query))
                {
                    $explodes = explode(' ', $query);
                    $abc = 0;
                    foreach($explodes as $explode)
                    {
                        $filter = Filt::where('query',$explode)->count();
                        if($filter > 0)
                        {
                            $abc = 1;
                        }
                    }
                    if($abc == 0)
                    {
                        $tag = str_replace(' ','-',$query);
                        $check = Sear::where('query',$tag)->count();
                        if($check == 0 )
                        {
                            $search = new Sear();
                            $search->query = $tag;
                            $search->save();
                        }
                    }
                }
            }
        }
        
        $category = Tag::find($id);
        if(isset($category))
        {
            $posts = $category->posts()->orderBy('created_at','desc')->paginate(20);
            $cats = Cat::orderBy('created_at','asc')->get();
            return View::make('category',['category'=>$category,'posts'=>$posts,'cats'=>$cats]);
        }
        else
        {
            return Redirect::to('/');
        }
    }
}
