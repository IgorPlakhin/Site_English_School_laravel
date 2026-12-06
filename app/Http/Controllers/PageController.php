<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LibraryCategory;


class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', ['title' => 'About']);
    }

    public function home()
    {
        
        return view('pages.home', ['title' => 'Home']);
    }
public function login()
{
    return view('pages.login', ['title' => 'Login']);
}

public function contacts()
{
    return view('pages.contacts', ['title' => 'Contacts']);
}

    public function test2()
{
    return view('pages.test2', ['title' => 'Test']);
}

       public function comments()
{
    return view('pages.comments', ['title' => 'comments']);
}

public function library(Request $request)
{
   

    $categories = LibraryCategory::orderBy('sort_order')
        ->with(['files' => fn ($q) => $q->where('is_active', true)->orderBy('title')])
        ->get();

    $activeSlug = $request->query('cat');
    $activeCat  = $categories->firstWhere('slug', $activeSlug) ?? $categories->first();

    if (!$activeCat) {
        abort(404, 'Категория не найдена');
    }

    return view('pages.library', [
        'categories' => $categories,
        'activeCat'  => $activeCat,
    ]);
}


}
