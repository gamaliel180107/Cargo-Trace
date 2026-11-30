<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Switch the UI language and redirect back.
     */
    public function switch(Request $request, string $locale): \Illuminate\Http\RedirectResponse
    {
        $allowed = ['en', 'id'];

        if (in_array($locale, $allowed)) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
