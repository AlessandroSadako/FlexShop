<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class RevisorController extends Controller
{
    public function index()
    {
        $article_to_check = Article::where("is_accepted", null)->first();
        return view("revisor.index", compact("article_to_check"));
    }

    public function accept(Article $article)
    {
        $article->setAccepted(true);
        return redirect()->back()->with("messageAccept", "Hai accettato l'articolo $article->title");
    }

    public function reject(Article $article)
    {
        $article->setAccepted(false);
        return redirect()->back()->with("messageReject", "Hai rifiutato l'articolo $article->title");
    }

    public function revisorMake(User $user)
    {
        Artisan::call("app:make-user-revisor", ["email" => $user->email]);
        return redirect(route("home"))->with("successMessage", "L'utente $user->name è ora un revisore");
    }

    public function undoLast()
    {
        $lastArticle = Article::where('revised_by', auth()->id())
            ->orderBy('revised_at', 'desc')
            ->first();

        if ($lastArticle) {
            $lastArticle->setAccepted(null);
            $lastArticle->save();

            return redirect()->back()->with('message', 'Ultima azione annullata: articolo di nuovo in revisione');
        }

        return redirect()->back()->with('error', 'Nessuna azione da annullare');
    }
}
