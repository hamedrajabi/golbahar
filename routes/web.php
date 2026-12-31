<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/neighbors/{title?}', function () {
  return view('site/neighbors');
});

Route::get('/neighbor/{id}/{title?}', function () {
  return view('site/neighbor-detail');
});
Route::get('/site/product/{title}', function () {
    return view('site/product}');
});


Route::get('/chika/{title?}', function () {
    return view('site/vila_chika');
});
Route::get('/aseman/{title?}', function () {
    return view('site/vila_aseman');
});
Route::get('/seva/{title?}', function () {
  return view('site/vila_seva');
});
Route::get('/nature/{title?}', function () {
  return view('site/nature');
});
Route::get('/worlds/{title?}', function () {
  return view('site/worlds');
})->name('site.worlds');
// صفحات معرفی اختصاصی محصولات (قبل از روت عمومی product/{id})
Route::get('/product/چای-بادرنجبویه', function () {
  return view('site/product_balm');
})->name('site.product_balm');
Route::get('/product/روغن-کلزا', function () {
  return view('site/product_canola');
})->name('site.product_canola');
Route::get('/product/چای-سوا', function () {
  //return view('site/product_seva');
  return view('site/product_seva_classic');
})->name('site.product_seva');
Route::get('/product/چای-سوا-کلاسیک', function () {
  return view('site/product_seva_classic');
})->name('site.product_seva_classic');
Route::get('/product/چای-سوا-لوکس', function () {
  return view('site/product_seva_luxe');
})->name('site.product_seva_luxe');
Route::get('/product/برنج', function () {
  return view('site/product_rice');
})->name('site.product_rice');
Route::get('/product/آرد-برنج', function () {
  return view('site/product_rice_flour');
})->name('site.product_rice_flour');
Route::get('/product/برنج-شابج', function () {
  return view('site/product_shabej');
})->name('site.product_shabej');
Route::get('/product/چای-جنگلی-افرا', function () {
  return view('site/product_afra_tea');
})->name('site.product_afra_tea');
Route::get('/product/عسل-طبیعی', function () {
  return view('site/product_honey');
})->name('site.product_honey');
Route::get('/product/توت‌-فرنگی', function () {
  return view('site/product_strawberry');
})->name('site.product_strawberry');
Route::get('/product/تخم-مرغ-و-تخم-اردک', function () {
  return view('site/product_eggs');
})->name('site.product_eggs');
Route::get('/product/گل-و-گیاه-تزئینی', function () {
  return view('site/product_plants');
})->name('site.product_plants');
Route::get('/afra/{title?}', function () {
  return view('site/vila_afra');
});
Route::get('/farm/{title?}', function () {
  return view('site/vila_golbahar');
})->name('site.farm');
Route::get('/tooka/{title?}', function () {
  return view('site/vila_tooka');
});
Route::get('/comingsoon/{title?}', function () {
  return view('site/vila_soon');
});
Route::get('/','App\Http\Controllers\site\mainController@index');

Route::get('/home','App\Http\Controllers\site\mainController@index');
Route::get('/cart','App\Http\Controllers\site\mainController@index');

Route::get('/golbahar_store/{title}','App\Http\Controllers\site\mainController@golbahar_store');
Route::get('/kamrouz_store/{title}','App\Http\Controllers\site\mainController@kamrouz_store');

Route::get('/about','App\Http\Controllers\site\mainController@about');
Route::get('/contact','App\Http\Controllers\site\mainController@contact');

Route::get('/social_responsibility','App\Http\Controllers\site\mainController@social_responsibility');

// صفحات مسئولیت اجتماعی
Route::get('/social_responsibility/{topic}', function ($topic) {
    $map = [
        'گل-بهار-و-مدرسه' => 'site.school',
        'زمین-و-تنوع-زیستی' => 'site.nature',
        'زنجیره-تامین-عادلانه' => 'site.fair_supply',
        'سرمایه-اجتماعی' => 'site.social_capital',
    ];
    $key = urldecode($topic);
    abort_unless(isset($map[$key]), 404);
    return view($map[$key]);
});

/* ---------------------------- Site (data-driven) ---------------------------- */
Route::get('/products2', 'App\Http\Controllers\site\mainController@products2');
Route::get('/products', 'App\Http\Controllers\site\mainController@products')->name('site.products');
Route::get('/products/{title}', 'App\Http\Controllers\site\mainController@products');
Route::get('/product/{id}/{title?}', 'App\Http\Controllers\site\mainController@product')->name('site.product');
Route::get('/articles', 'App\Http\Controllers\site\mainController@articles')->name('site.articles');
Route::get('/article/{id}/{title?}', 'App\Http\Controllers\site\mainController@article')->name('site.article');
Route::post('/article/{id}/comment', 'App\Http\Controllers\site\mainController@comment')->name('site.article.comment');
Route::post('/contact-send', 'App\Http\Controllers\site\mainController@sendContact')->name('site.contact.send');

/* ---------------------------- Admin panel (manage) ---------------------------- */

Route::prefix('manage')->namespace('App\Http\Controllers\manage')->group(function () {

    Route::get('/login', 'AuthController@showLogin')->name('login')->middleware('guest');
    Route::post('/login', 'AuthController@login')->name('login.post')->middleware('guest');
    Route::match(['get', 'post'], '/logout', 'AuthController@logout')->name('logout')->middleware('auth');

    Route::middleware('auth')->group(function () {

        Route::get('/', 'DashboardController@index')->name('manage.dashboard');

        // Ajax image upload
        Route::post('upload-image', 'ImageUploadController@store')->name('manage.upload-image');
        Route::delete('upload-image', 'ImageUploadController@destroy')->name('manage.upload-image.destroy');

        // Shop
        Route::resource('products', 'ProductController')->except(['show']);
        Route::resource('banners', 'BannerController')->except(['show']);
        Route::resource('sliders', 'SliderController')->except(['show']);

        // Content
        Route::resource('articles', 'ArticleController')->except(['show']);
        Route::get('article-comments', 'ArticleCommentController@index')->name('article-comments.index');
        Route::post('article-comments/{comment}/toggle', 'ArticleCommentController@toggle')->name('article-comments.toggle');
        Route::delete('article-comments/{comment}', 'ArticleCommentController@destroy')->name('article-comments.destroy');

        // Pages
        Route::get('aboutme', 'AboutmeController@edit')->name('manage.aboutme');
        Route::post('aboutme', 'AboutmeController@update')->name('manage.aboutme.update');
        Route::get('social-responsibility', 'SocialResponsibilityController@edit')->name('manage.social_responsibility');
        Route::post('social-responsibility', 'SocialResponsibilityController@update')->name('manage.social_responsibility.update');

        // Communication
        Route::get('contactus', 'ContactUsController@index')->name('contactus.index');
        Route::get('contactus/{contact}', 'ContactUsController@show')->name('contactus.show');
        Route::delete('contactus/{contact}', 'ContactUsController@destroy')->name('contactus.destroy');

        // Settings
        Route::get('basevalue', 'BasevalueController@edit')->name('manage.basevalue');
        Route::post('basevalue', 'BasevalueController@update')->name('manage.basevalue.update');
        Route::get('mainpage-header', 'MainpageHeaderController@edit')->name('manage.mainpage_header');
        Route::post('mainpage-header', 'MainpageHeaderController@update')->name('manage.mainpage_header.update');

        // Users
        Route::resource('admin-users', 'AdminUserController')->except(['show'])->parameters(['admin-users' => 'user']);
        Route::get('site-users', 'SiteUserController@index')->name('site-users.index');
        Route::delete('site-users/{siteUser}', 'SiteUserController@destroy')->name('site-users.destroy');
    });
});








Route::get('/symlink', function () {
    Artisan::call('storage:link');
  });
  Route::get('/clear-cache', function() {
    $exitCode = Artisan::call('cache:clear');
    // return what you want
  });


