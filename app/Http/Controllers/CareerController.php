<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CareerRequestMail;

class CareerController extends Controller
{
    public function index()
    {
        return view('careers');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Invia email all’amministratore
        Mail::to('careers@theaulabpost.test')->send(new CareerRequestMail($data));

        return redirect()
            ->route('careers.index')
            ->with('success', 'Candidatura inviata con successo!');
    }
}
