<?php

namespace App\Http\Controllers;

use App\Mail\RecoveryMail;
use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller
{
    public function show($token)
    {
        $page = Page::where('token', $token)
            ->with(['images', 'audio'])
            ->firstOrFail();

        if (!$page->isPaid()) {
            abort(404, 'Página não encontrada ou pagamento pendente.');
        }

        return view('public.show', compact('page'));
    }

    public function recover()
    {
        return view('public.recover');
    }

    public function sendRecovery(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $pages = Page::where('user_email', $request->email)
            ->where('status', 'paid')
            ->get();

        if ($pages->isEmpty()) {
            return back()->with('error', 'Nenhuma página encontrada para este e-mail.');
        }

        Mail::to($request->email)->send(new RecoveryMail($pages));

        return back()->with('success', 'Links enviados para seu e-mail!');
    }
}
