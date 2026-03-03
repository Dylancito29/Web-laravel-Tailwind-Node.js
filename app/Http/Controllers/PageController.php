<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page with a listing of the latest questions.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        // Fetch questions eagerly loading the related author and category to prevent N+1 queries.
        // Orders them by creation date descending.
        $questions = Question::with(['user', 'category'])->latest()->get();

        return view('pages.home', compact('questions'));
    }
}
