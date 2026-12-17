<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function faq(): View
    {
        return view('faq.index', ['faqs' => Faq::where('is_published', true)->orderBy('sort_order')->get()]);
    }
}
