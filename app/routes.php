<?php


Route::get('/','HomeController@Index');
Route::post('/search','HomeController@Search');
Route::get('/search/{query}','HomeController@SearchResult');
Route::get('/news/{id}','HomeController@Single');
Route::get('/category/{id}','HomeController@Category');
Route::get('/source/{id}','HomeController@Source');
Route::get('/pages/{id}','HomeController@Pages');
Route::get('/tags/{id}/{name}','HomeController@Tag');

Route::get('sitemap.xml', 'SitemapsController@Home');
Route::get('/postsitemap{id}.xml', 'SitemapsController@PostSitemap');
Route::get('/archivesitemap{id}.xml', 'SitemapsController@ArchiveSitemap');
Route::get('/catsitemap.xml', 'SitemapsController@CatSitemap');
Route::get('/sitesitemap.xml', 'SitemapsController@SiteSitemap');
Route::get('/searchsitemap{id}.xml', 'SitemapsController@SearchSitemap');



Route::get('/login','UserController@Login');
Route::post('/login', array('before' => 'csrf', 'uses' => 'UserController@LoginHandle'));
Route::post('/logout', array('before' => 'auth|csrf', 'uses' => 'UserController@Logout'));

Route::group(array('before' => 'auth|csrf'), function()
{
    Route::get('/admin-panel','AdminController@Dashboard');

    // Categories
    Route::get('/admin-panel/cats','CatController@Cats');
    Route::post('/admin-panel/cats','CatController@CatsHandle');
    Route::post('/admin-panel/cats/edit/{id}','CatController@EditCats');
    Route::post('/admin-panel/cats/delete/{id}','CatController@DeleteCats');

    // Sites
    Route::get('/admin-panel/sites','SiteController@Sites');
    Route::post('/admin-panel/sites','SiteController@SitesHandle');
    Route::post('/admin-panel/sites/edit/{id}','SiteController@EditSites');
    Route::post('/admin-panel/sites/delete/{id}','SiteController@DeleteSites');

    // Posts
    Route::get('/admin-panel/posts','PostController@Posts');
    Route::post('/admin-panel/posts','PostController@PostsHandle');
    Route::get('/admin-panel/posts/search/{cat}/{site}/{query}','PostController@PostsSearch');
    Route::get('/admin-panel/posts/add','PostController@Add');
    Route::post('/admin-panel/posts/add','PostController@AddHandle');
    Route::get('/admin-panel/posts/edit/{id}','PostController@Edit');
    Route::post('/admin-panel/posts/edit/{id}','PostController@EditHandle');
    Route::post('/admin-panel/posts/delete/{id}','PostController@Delete');

    // Archive
    Route::get('/admin-panel/archive','ArchiveController@Archive');
    Route::post('/admin-panel/archive','ArchiveController@ArchiveHandle');
    Route::get('/admin-panel/archive/search/{query}','ArchiveController@ArchiveSearch');
    Route::post('/admin-panel/archive/delete/{id}','ArchiveController@Delete');

    // Posts
    Route::get('/admin-panel/pages','PageController@Pages');
    Route::get('/admin-panel/pages/add','PageController@Add');
    Route::post('/admin-panel/pages/add','PageController@AddHandle');
    Route::get('/admin-panel/pages/edit/{id}','PageController@Edit');
    Route::post('/admin-panel/pages/edit/{id}','PageController@EditHandle');
    Route::post('/admin-panel/pages/delete/{id}','PageController@Delete');

    // Filters
    Route::get('/admin-panel/filters','FilterController@Filters');
    Route::post('/admin-panel/filters','FilterController@Add');
    Route::post('/admin-panel/filters/delete/{id}','FilterController@Delete');


    // Setting
    Route::get('/admin-panel/setting','AdminController@Setting');
    Route::post('/admin-panel/setting','AdminController@SettingHandle');

    // ADS
    Route::get('/admin-panel/ads','AdminController@Ads');
    Route::post('/admin-panel/ads','AdminController@AdsHandle');

    // Main Menu
    Route::get('/admin-panel/menu','AdminController@Menu');
    Route::post('/admin-panel/menu','AdminController@MenuHandle');
    Route::post('/admin-panel/menu/edit/{id}','AdminController@EditMenu');
    Route::post('/admin-panel/menu/delete/{id}','AdminController@DeleteMenu');

    // Administrator
    Route::get('/admin-panel/profile','UserController@Administrator');
    Route::post('/admin-panel/profile','UserController@AdministratorHandle');

    Route::get('/admin-panel/pass','UserController@Changepass');
    Route::post('/admin-panel/pass','UserController@ChangepassHandle');

    // Upload Image
    Route::get('/admin-panel/upload','AdminController@Upload');
    Route::post('/admin-panel/upload','AdminController@UploadHandle');

    Route::get('/admin-panel/search-tags','SearchController@Tags');
    Route::post('/admin-panel/search-tags','SearchController@TagsHandle');
    Route::post('/admin-panel/search-tags/delete/{id}','SearchController@DelTags');

    // ---------------------------------> RSS <-------------------------------------
    Route::get('/admin-panel/feeds','FeedController@Feeds');
    Route::post('/admin-panel/feeds','FeedController@FeedsHandle');
    Route::post('/admin-panel/feeds/edit/{id}','FeedController@EditFeeds');
    Route::post('/admin-panel/feeds/delete/{id}','FeedController@DeleteFeeds');

    Route::get('/admin-panel/feeds/test','FeedController@Test');
    Route::post('/admin-panel/feeds/test','FeedController@TestHandle');
    Route::post('/admin-panel/feeds/test/page','FeedController@TestPage');

    // Wordpress feeds
    Route::get('/admin-panel/wpfeeds','FeedController@Wpfeeds');
    Route::post('/admin-panel/wpfeeds','FeedController@WpfeedsHandle');
    Route::post('/admin-panel/wpfeeds/edit/{id}','FeedController@EditWpfeeds');
    Route::post('/admin-panel/wpfeeds/delete/{id}','FeedController@DeleteWpfeeds');

});

Route::group(array('before' => 'auth|csrf'), function()
{
    Route::post('/refresh','RefreshController@Refresh');
    Route::post('/wp-refresh','RefreshController@WpRefresh');
});
