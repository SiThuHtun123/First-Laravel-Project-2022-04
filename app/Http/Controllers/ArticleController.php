<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'detail']);    
    }

    public function index()
    {
        $data = Article::latest()->paginate(5);
        return view('articles.index', [
            'articles' => $data
        ]);
    }

    public function detail($id)
    {
        $data = Article::find($id);
        return view('articles.detail', [
            'article' => $data
        ]);
    }

    public function add()
    {
        $data = [
            ["id" => 1, "name" => "News"],
            ["id" => 2, "name" => "Lang"],
            ["id" => 3, "name" => "Tech"],
            ["id" => 4, "name" => "World"],
            ["id" => 5, "name" => "Local"],
        ];
        return view('articles.add', [
            'categories' => $data
        ]);
    }

    public function create()
    {
        $validator = validator(request()->all(), [
            'title' => 'required',
            'body' => 'required',
            'category_id' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $article = new Article;
        $article->title = request()->title;
        $article->body = request()->body;
        $article->category_id = request()->category_id;
        $article->user_id = auth()->user()->id;
        $article->save();

        return redirect("/articles");
    }


    public function delete($id)
    {
        $article = Article::find($id);

        if (Gate::denies('delete-article', $article)) {
            return back()->with('info', 'Unauthorize');
        }

        $article->delete();
        return redirect('/articles')->with('info', 'Article deleted');
    }

    public function edit($id)
    {
        $data = Article::find($id);

        if (Gate::denies('edit-article', $data)) {
            return back()->with('info', 'Unauthorize');
        }

        $categoryData = Category::all();

        return view('articles.edit', [
            "article" => $data,
            "categories" => $categoryData,
        ]);
    }

    public function update($id)
    {
        $article = Article::find($id);
        $article->title = request()->title;
        $article->body = request()->body;
        $article->category_id = request()->category_id;
        $article->save();

        return redirect("/articles/detail/$id");
    }
}
