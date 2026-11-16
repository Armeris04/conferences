


<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ConferencesController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

// $posts = [
//     1=> [
//         'title'=>'First article',
//         'content'=>'first article content',
//         'is_new'=>true,
//         'authors'=>[
//             1 => [
//                 'name'=>'John',
//                 'surname'=>'Doe'
//             ],
//         ],

//     ],
//     2=> [
//         'title'=>'Second article',
//         'content'=>'Second article content',
//         'is_new'=>false,
//         'authors'=>[
//             1 => [
//                 'name'=>'Sam',
//                 'surname'=>'Smith'
//             ],
//         ],
//     ],
// ];

// Route::get('/', function()
// {
//     return view('articles.index', []);
// });

//     Route::get('/articles/{id}', function ($articleID) {
//         $articles = [
//             1=> [
//                 'title'=> 'pirmas straipsninis',
//                 'content'=> 'pirmo straipsnio turinys cia'
//                 ],
//             2=> [
//                 'title'=> 'antras straipsinis',
//                 'content'=> 'antro straipsnio turinys cia'
//                 ],
//         ];
//     return view('posts.show',['article'=>$articles[$articleID]]);
// })->name('home.show');

Route::get('/', function () {
    return view('conferences.login');
})->name('login');

Route::get('/home', [HomeController::class, 'index'])->name('conferences.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('conferences.contacts');
Route::resource('conferences', ConferencesController::class);

Route::get('/edit', function () {
    return view('conferences.edit');
})->name('edit');

Route::get('/create', function () {
    return view('conferences.create');
})->name('create');

// Route::prefix('/user')->name('user.')->group(function () use ($users) {
//     Route::get('{id}', function ($id) use( $users) {
//         if(Carbon::parse($users[$id]['birthday'])->age>13) {
//             return redirect()->route('dashboard');
//         }

//         abort (403);
//         });

//     Route::get('{id}/cart', function ($id) use ($users){
//         return response ('success', 200)
//         ->cookie('USER_CART', json_encode($users[$id]['cart']), 3600);
//     })->name('cart');

//     Route::get('list/filter', function(Request $request){
//     return response()->json($request->query());
//     });
// });

// Route::resource('articles', ArticleController::class)->only(['index', 'show','create', 'store']);

/* daisyUI, BoostLaravel */
