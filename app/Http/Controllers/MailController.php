<?php

namespace App\Http\Controllers;

use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use TheSeer\Tokenizer\Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function revisorRequest()
    {
        return view("revisor.request");
    }

    public function revisorSubmit(Request $request)
    {
        $name = $request->name;
        $body = $request->body;

        Mail::to("info@flexshop.com")->send(new BecomeRevisor(Auth::user(), $name, $body));
        return redirect(route("home"))->with("successMessage", "La tua richiesta é stata inviata");
    }
}
