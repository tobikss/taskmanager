<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, $locale)
    {
        if (in_array($locale, ['en', 'lv'])) {
            $request->session()->put('locale', $locale);
            $request->session()->save();
        }
        return redirect()->to(route('tasks.index'));
    }
}