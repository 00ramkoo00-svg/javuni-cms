<?php

class SitemapsController extends BaseController {


    public function Home()
    {
        $postPages = (int) ceil(Post::count() / 2000);
        for($j = 1 ; $j <= $postPages ; $j++)
        {
            Sitemap::addSitemap(asset('/postsitemap'.$j.'.xml'));
        }
        $archivePages = (int) ceil(Archive::count() / 2000);
        for($j = 1 ; $j <= $archivePages ; $j++)
        {
            Sitemap::addSitemap(asset('/archivesitemap'.$j.'.xml'));
        }
        $searchPages = (int) ceil(Sear::count() / 2000);
        for($j = 1 ; $j <= $searchPages ; $j++)
        {
            Sitemap::addSitemap(asset('/searchsitemap'.$j.'.xml'));
        }
        Sitemap::addSitemap(asset('/catsitemap.xml'));
        Sitemap::addSitemap(asset('/sitesitemap.xml'));
        return Sitemap::renderSitemapIndex();
    }

    public function PostSitemap($id)
    {
        $i = $id - 1;
        $skip = $i * 2000;
        $posts = Post::orderBy('created_at','asc')->skip($skip)->take(2000)->get();
        foreach ($posts as $post)
        {
            Sitemap::addTag(asset('/news/'.$post->id), $post->created_at, 'weekly', '0.8');
        }
        return Sitemap::renderSitemap();
    }

    public function ArchiveSitemap($id)
    {
        $i = $id - 1;
        $skip = $i * 2000;
        $posts = Archive::orderBy('created_at','asc')->skip($skip)->take(2000)->get();
        foreach ($posts as $post)
        {
            Sitemap::addTag(asset('/news/'.$post->id), $post->created_at, 'weekly', '0.8');
        }
        return Sitemap::renderSitemap();
    }
    public function CatSitemap()
    {
        Sitemap::addTag(asset('/'),null,'daily', '1');
        $cats = Cat::all();
        foreach ($cats as $cat)
        {
            Sitemap::addTag(asset('/category/'.$cat->id), $cat->created_at, 'daily', '0.8');
        }
        return Sitemap::renderSitemap();
    }
    public function SiteSitemap()
    {
        $sites = Site::all();
        foreach ($sites as $site)
        {
            Sitemap::addTag(asset('/source/'.$site->id), $site->created_at, 'daily', '0.8');
        }
        return Sitemap::renderSitemap();
    }
    public function SearchSitemap($id)
    {
        $i = $id - 1;
        $skip = $i * 2000;
        $posts = Sear::orderBy('created_at','asc')->skip($skip)->take(2000)->get();
        foreach ($posts as $post)
        {
            Sitemap::addTag(asset('/search/'.$post->query), $post->created_at, 'weekly', '0.8');
        }
        return Sitemap::renderSitemap();
    }
}