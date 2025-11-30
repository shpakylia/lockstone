<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show($slug = null)
    {
//        if( !empty($slug) && !in_array($slug, ['about-us', 'contact-us', 'car-rent', 'services'])) {
//            return view('404');
//        }

        $slug = $slug ?? 'home';
        return view('layout', compact('slug'));
    }
}
