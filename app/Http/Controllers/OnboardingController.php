<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        if ($user?->onboarded_at) {
            return redirect()->route('home');
        }
        return view('onboarding.form', compact('user'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'age'            => ['nullable','integer','min:10','max:120'],
            'gender'         => ['nullable','string','max:20'],
            'marital_status' => ['nullable','string','max:30'],
            'tastes'         => ['nullable','string','max:2000'],
            'newspapers'     => ['nullable','string','max:255'],
            'car'            => ['nullable','string','max:120'],
            'films_music'    => ['nullable','string','max:255'],
            'websites'       => ['nullable','string','max:2000'],
            'hobbies'        => ['nullable','string','max:2000'],
            'attitudes'      => ['nullable','string','max:255'],
            'job'            => ['nullable','string','max:120'],
        ]);

        $user->fill($data);
        $user->onboarded_at = now();
        $user->save();

        return redirect()->route('home')->with('success','Profilo completato!');
    }
}