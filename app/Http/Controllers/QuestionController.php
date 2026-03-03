<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionShowLoader;

class QuestionController extends Controller
{
    /**
     * Display the specified question.
     *
     * @param Question $question
     * @param QuestionShowLoader $loader
     * @return \Illuminate\View\View
     */
    public function show(Question $question, QuestionShowLoader $loader)
    {
        // Load the question's relationships via the dedicated loader to avoid N+1 issues
        $loader->load($question);

        return view('questions.show', [
            'question' => $question,
        ]);
    }

    /**
     * Display a paginated listing of all questions.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $questions = Question::with([
            'user',
            'category',
        ])
        ->latest()
        ->paginate(24);

        return view('questions.index',[
            'questions' => $questions,
        ]);
    }

    /**
     * Show the form for creating a new question.
     * Fetches all available categories to populate the select dropdown.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $categories = Category::all();

        return view('questions.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created question in the database.
     *
     * @param StoreQuestionRequest $request The validated request data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreQuestionRequest $request)
    {
        $question = Question::create([
            'user_id'      => auth()->id(),
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'description'  => $request->description,
        ]);

        return redirect()->route('questions.show', $question);
    }

    /**
     * Show the form for editing an existing question.
     *
     * @param Question $question
     * @return \Illuminate\View\View
     */
    public function edit(Question $question)
    {
        $categories = Category::all();
        return view('questions.edit', [
            'question'   => $question,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified question in the database.
     *
     * @param UpdateQuestionRequest $request The validated request data
     * @param Question $question
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $question->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('questions.show', $question);
    }

    /**
     * Remove the specified question from the database.
     *
     * @param Question $question
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('home');
    }
}

