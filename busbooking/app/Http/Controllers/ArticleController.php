<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Etiquette;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return view('article.index', compact('articles'));
    }

    public function show($id)
    {
        return "Article avec l'id $id";
    }

    public function create(Request $request)
    {
        //    $datas = $request->all();

        //    $article = Article::create($datas);

        //    return $article;
        $categories = Categorie::all();
        $etiquettes = Etiquette::all();

        return view('article.create', compact('categories', 'etiquettes'));
    }

    public function store(Request $request)
    {
        $datas = $request->all();

        // dd($datas);
        $ets_ids = $datas['etiquettes_id'];
        $article = Article::create($datas);

        $article->etiquettes()->sync($ets_ids);

        return to_route('articles.index')->with('success', "Article $article->titre a bien été créé avec succès");
        // dd($datas);
    }

    public function update(Request $request, $id)
    {
        return "Article avec l'id $id mis à jour avec le titre ";
    }

    public function delete($id)
    {
        return "Article avec l'id $id supprimé";
    }
}
