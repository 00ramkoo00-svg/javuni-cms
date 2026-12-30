<?php

class RefreshController extends BaseController {

     public function Refresh()
     {

         ini_set('max_execution_time', 3000);

         $setting = Setting::find(1);
         if (!$setting)
         {
            Log::error('Feed refresh could not start because settings are missing.');
            return Redirect::to('/admin-panel/feeds')->with('error','تنظیمات سایت پیدا نشد.');
         }

         $feedcount = Feed::count();

         $id = $setting->fcount * 5;

         if($id >= $feedcount)
         {
            $setting->fcount = 0;
            $setting->save();

            $id = $setting->fcount;
         }

         $feeds = Feed::orderBy('created_at','asc')->skip($id)->take(5)->get();

         $setting->fcount++;
         $setting->save();

         $failures = 0;
         foreach($feeds as $feed)
         {
             try
             {
                 $flux = javuni_parse_xml(javuni_fetch_url($feed->url));
             }
             catch (RuntimeException $exception)
             {
                 Log::warning('RSS feed refresh failed for feed '.$feed->id.': '.$exception->getMessage());
                 $failures++;
                 continue;
             }

             if (!isset($flux->channel->item))
             {
                 Log::warning('RSS feed '.$feed->id.' has no channel items.');
                 $failures++;
                 continue;
             }

             foreach($flux->channel->item as $flu)
             {
                 $check = Post::orderBy('created_at','desc')->where('title',$flu->title)->first();
                 if(empty($check))
                 {
                    $texthtml = (string) $flu->description;
                    $articleUrl = (string) $flu->link;
                    if (javuni_is_http_url($articleUrl))
                    {
                        try
                        {
                            $fullText = javuni_parse_xml(javuni_fetch_url('https://ftr.fivefilters.org/makefulltextfeed.php?url='.urlencode($articleUrl)));
                            if (isset($fullText->channel->item[0]->description))
                            {
                                $texthtml = (string) $fullText->channel->item[0]->description;
                            }
                        }
                        catch (RuntimeException $exception)
                        {
                            Log::warning('Full-text article fetch failed: '.$exception->getMessage());
                            $failures++;
                        }
                    }

                    preg_match('/< *img[^>]*src *= *["\']?([^"\']*)/i', $texthtml, $img);

                    $txt = strip_tags($texthtml,'<p><b><img><h1><h2><h3><h4><h5><h6><strong><small><span><div><br><table><thead><tbody><th><tr><td>');
                    $content = str_replace("<p>This entry passed through the Full-Text RSS service - if this is your content and you're reading it on someone else's site, please read the FAQ at fivefilters.org/content-only/faq.php#publishers.<br />Recommended article from FiveFilters.org: Most Labour MPs in the UK Are Revolting.</p>","",$txt);
                    $content = str_replace("<p><strong>Let's block ads!</strong> (Why?)</p>","",$content);

                    $post = new Post();
                    $post->title = $flu->title;
                    $post->content = $content;
                    $post->description = strip_tags($flu->description);
                    if(!empty($img[1]))
                    {
                        $post->thumbnail = $img[1];
                    }
                    else
                    {
                        $post->thumbnail = asset('/img/noimage.jpg');
                    }
                    $post->cat = $feed->cat;
                    $post->site = $feed->site;
                    $post->views = 0;
                    $post->source = $articleUrl;
                    $post->save();

                    $rel = new Pcat();
                    $rel->cat_id = $feed->cat;
                    $rel->post_id = $post->id;
                    $rel->save();

                    $first = Post::first();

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
                 }
             }
         }
         $message = $failures ? 'بروزرسانی انجام شد؛ برخی فیدها یا پیش‌نمایش‌ها دریافت نشدند.' : 'بروزرسانی فیدها انجام شد.';
         return Redirect::to('/admin-panel/feeds')->with($failures ? 'error' : 'message',$message);
     }

     public function WpRefresh()
     {

         ini_set('max_execution_time', 3000);

         $feeds = Wpfeed::orderby('created_at','desc')->get();
         $failures = 0;

         foreach($feeds as $feed)
         {
             try
             {
                 $flux = javuni_parse_xml(javuni_fetch_url($feed->url));
             }
             catch (RuntimeException $exception)
             {
                 Log::warning('WordPress RSS refresh failed for feed '.$feed->id.': '.$exception->getMessage());
                 $failures++;
                 continue;
             }

             if (!isset($flux->channel->item))
             {
                 Log::warning('WordPress RSS feed '.$feed->id.' has no channel items.');
                 $failures++;
                 continue;
             }

             foreach($flux->channel->item as $flu)
             {
                 $check = Post::orderBy('created_at','desc')->where('title',$flu->title)->first();
                 if(empty($check))
                 {

                    $texthtml = (string) $flu->description;
                    preg_match('/< *img[^>]*src *= *["\']?([^"\']*)/i', $texthtml, $img);

                    $txt = strip_tags($flu->description,'<p><b><img><h1><h2><h3><h4><h5><h6><strong><small><span><div><br><table><thead><tbody><th><tr><td>');
                    $content = str_replace("<p>This entry passed through the Full-Text RSS service - if this is your content and you're reading it on someone else's site, please read the FAQ at fivefilters.org/content-only/faq.php#publishers.<br />Recommended article from FiveFilters.org: Most Labour MPs in the UK Are Revolting.</p>","",$txt);
                    $content = str_replace("<p><strong>Let's block ads!</strong> (Why?)</p>","",$content);

                    $post = new Post();
                    $post->title = $flu->title;
                    $post->content = $content;
                    $post->description = strip_tags($flu->description);
                    if(!empty($img[1]))
                    {
                        $post->thumbnail = $img[1];
                    }
                    else
                    {
                        $post->thumbnail = asset('/img/noimage.jpg');
                    }
                    $post->cat = $feed->cat;
                    $post->site = $feed->site;
                    $post->views = 0;
                    $post->source = (string) $flu->link;
                    $post->save();

                    $rel = new Pcat();
                    $rel->cat_id = $feed->cat;
                    $rel->post_id = $post->id;
                    $rel->save();

                    $first = Post::first();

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
                 }
             }
         }
         $message = $failures ? 'بروزرسانی انجام شد؛ برخی فیدها دریافت نشدند.' : 'بروزرسانی فیدهای وردپرسی انجام شد.';
         return Redirect::to('/admin-panel/wpfeeds')->with($failures ? 'error' : 'message',$message);
     }



}