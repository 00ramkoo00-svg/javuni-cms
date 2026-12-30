<?php

class FeedController extends BaseController {

	public function Feeds()
	{
		$cats = Cat::orderBy('created_at','asc')->get();
		$sites = Site::orderBy('created_at','asc')->get();
		$posts = Feed::orderBy('created_at','desc')->paginate(10);
		return View::make('admin.feeds',['posts'=>$posts,'cats'=>$cats,'sites'=>$sites]);
	}

	public function FeedsHandle()
	{
		$url = Input::get('url');
		if (!javuni_is_http_url($url))
		{
			return Redirect::back()->withInput()->with('error','لطفا یک آدرس معتبر HTTP یا HTTPS وارد کنید.');
		}

		$post = new Feed();
		$post->url = $url;
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->save();
		return Redirect::back()->with('message','فید جدید افزوده شد.');
	}
	public function EditFeeds($id)
	{
		$post = Feed::find($id);
		if (!$post)
		{
			App::abort(404);
		}

		$url = Input::get('url');
		if (!javuni_is_http_url($url))
		{
			return Redirect::back()->withInput()->with('error','لطفا یک آدرس معتبر HTTP یا HTTPS وارد کنید.');
		}

		$post->url = $url;
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->save();
		return Redirect::back()->with('message','ذخیره شد');
	}
	public function DeleteFeeds($id)
	{
		$post = Feed::find($id);
		if (!$post)
		{
			App::abort(404);
		}

		$post->delete();
		return Redirect::back()->with('message','حذف شد.');
	}


	public function Test()
	{
		return view::make('admin.feeds_test');
	}
	public function TestHandle()
	{
		try
		{
			$flux = javuni_parse_xml(javuni_fetch_url(Input::get('url')));
		}
		catch (RuntimeException $exception)
		{
			Log::warning('RSS feed test failed: '.$exception->getMessage());
			return Redirect::back()->withInput()->with('error','دریافت یا خواندن فید ناموفق بود. آدرس و قالب XML را بررسی کنید.');
		}

		$check = isset($flux->channel->item[0]->title) ? (string) $flux->channel->item[0]->title : '';
		if(!empty($check))
		{
			return Redirect::back()->with('message','این فید مورد تایید است و می توانید از آن استفاده کنید.');
		}
		else
		{
			return Redirect::back()->with('message','متاسفانه این فید مورد تایید نیست.');
		}
	}

	public function TestPage()
	{
		$url = Input::get('url');
		if (!javuni_is_http_url($url))
		{
			return Redirect::back()->withInput()->with('error','لطفا یک آدرس معتبر HTTP یا HTTPS وارد کنید.');
		}

		try
		{
			$content = javuni_fetch_url('https://ftr.fivefilters.org/makefulltextfeed.php?url='.urlencode($url));
			$feed = javuni_parse_xml($content);
		}
		catch (RuntimeException $exception)
		{
			Log::warning('Article preview failed: '.$exception->getMessage());
			return Redirect::back()->withInput()->with('error','دریافت پیش‌نمایش ناموفق بود. آدرس صفحه را بررسی کنید.');
		}

		if (!isset($feed->channel->item[0]))
		{
			return Redirect::back()->withInput()->with('error','برای این آدرس پیش‌نمایشی پیدا نشد.');
		}

		$item = $feed->channel->item[0];
		$txt = strip_tags((string) $item->description,'<p><b><img><h1><h2><h3><h4><h5><h6><strong><small><span><div><br>');
        $content = str_replace("This entry passed through the Full-Text RSS service - if this is your content and you're reading it on someone else's site, please read the FAQ at fivefilters.org/content-only/faq.php#publishers.","",$txt);

		$demo_title = (string) $item->title;
		$demo_content = javuni_safe_html($content);

        $cats = Cat::orderBy('created_at','asc')->get();
        return View::make('test_view',['demo_title'=>$demo_title,'demo_content'=>$demo_content,'cats'=>$cats]);
	}

	// Wordpress Feeds
	public function Wpfeeds()
	{
		$cats = Cat::orderBy('created_at','asc')->get();
		$sites = Site::orderBy('created_at','asc')->get();
		$posts = Wpfeed::orderBy('created_at','desc')->paginate(10);
		return View::make('admin.wpfeeds',['posts'=>$posts,'cats'=>$cats,'sites'=>$sites]);
	}

	public function WpfeedsHandle()
	{
		$url = Input::get('url');
		if (!javuni_is_http_url($url))
		{
			return Redirect::back()->withInput()->with('error','لطفا یک آدرس معتبر HTTP یا HTTPS وارد کنید.');
		}

		$post = new Wpfeed();
		$post->url = $url;
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->save();
		return Redirect::back()->with('message','فید جدید افزوده شد.');
	}
	public function EditWpfeeds($id)
	{
		$post = Wpfeed::find($id);
		if (!$post)
		{
			App::abort(404);
		}

		$url = Input::get('url');
		if (!javuni_is_http_url($url))
		{
			return Redirect::back()->withInput()->with('error','لطفا یک آدرس معتبر HTTP یا HTTPS وارد کنید.');
		}

		$post->url = $url;
		$post->cat = Input::get('cat');
		$post->site = Input::get('site');
		$post->save();
		return Redirect::back()->with('message','ذخیره شد');
	}
	public function DeleteWpfeeds($id)
	{
		$post = Wpfeed::find($id);
		if (!$post)
		{
			App::abort(404);
		}

		$post->delete();
		return Redirect::back()->with('message','حذف شد.');
	}
}