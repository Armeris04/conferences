<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * 
     * @return View
     */
    

    public function index(): View
    {
        return view("articles.index");
    }


        /**
     * 
     * @return View
     */
    

    public function create(): View
    {
        return view("articles.create");
    }
//     /**
//      * @var array
//      */

//     protected array $articles = [
//         1=> [
//             'title' => 'First article',
//             'content'=> 'Lorem ipsum dolor sit amet',
//         ],
//         2=> [
//             'title'=> 'Second article',
//             'content'=> 'Aut ducimus enim in veniam',
//         ],
//     ];

//     /**
//      * @return View
//      */
//     public function index(): View
//     {
//         return view('articles.index', ['articles' => $this->articles]);
//     }

//     /**
//      * @param int $id
//      * @return View
//      */
//     public function show(int $id): View
//     {
//         abort_if(!isset($this->articles[$id]), 404);

//         return view('articles.show', ['articles' => $this->articles[$id]]);
//     }
// }
}