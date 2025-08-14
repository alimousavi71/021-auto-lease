<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified page.
     */
    public function show($slug)
    {
        $page = Page::findBySlug($slug);

        if (!$page) {
            abort(404);
        }

        return view('site.page', compact('page'));
    }
}
