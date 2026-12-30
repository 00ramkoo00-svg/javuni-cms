<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RefreshStats extends Command {

	/**
	 * The console command name.
	 *
	 * @var string
	 */
	protected $name = 'refresh:stats';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Command description.';

	/**
	 * Create a new command instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Execute the console command.
	 *
	 * @return mixed
	 */
	public function fire()
	{
		ini_set('max_execution_time', 300);

	    $feeds = Feed::all();

	    foreach($feeds as $feed)
	    {
	        $contents = file_get_contents($feed->url);
	        $flux = new SimpleXmlElement($contents);

	        foreach($flux->channel->item as $flu)
	        {
	            $check = Post::where('title',$flu->title)->first();
	            if(empty($check))
	            {
	                $content = file_get_contents('http://ftr.fivefilters.org/makefulltextfeed.php?url='.$flu->link);
	                $flus = new SimpleXmlElement($content);

	                foreach($flus->channel->item as $item)
	                {
	                    $texthtml = $item->description;
	                    preg_match('/< *img[^>]*src *= *["\']?([^"\']*)/i', $texthtml, $img);

	                    $txt = strip_tags($item->description,'<p><b><img><h1><h2><h3><h4><h5><h6><strong><small><span><div><br>');
	                    $content = str_replace("This entry passed through the Full-Text RSS service - if this is your content and you're reading it on someone else's site, please read the FAQ at fivefilters.org/content-only/faq.php#publishers.","",$txt);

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
	                    $post->source = $flu->link;
	                    $post->save();
	                }

	            }
	        }
	    }

	}

	/**
	 * Get the console command arguments.
	 *
	 * @return array
	 */
	protected function getArguments()
	{
		return array(
			// array('example', InputArgument::REQUIRED, 'An example argument.'),
		);
	}

	/**
	 * Get the console command options.
	 *
	 * @return array
	 */
	protected function getOptions()
	{
		return array(
			// array('example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null),
		);
	}

}
