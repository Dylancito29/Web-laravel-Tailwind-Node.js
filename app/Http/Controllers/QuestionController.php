<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * 🕵️‍♀️ Method: show()
     * ------------------
     * Purpose: Displays a single question with all its juicy details.
     *
     * @param Question $question
     *      ✨ "Route Model Binding" Magic:
     *      Laravel sees the URL is `/questions/{question}` and automatically assumes
     *      you want the Question model with that ID. It fetches it from the DB for you!
     *      So, $question is already the data, not just an ID number.
     */
    public function show(Question $question)
    {
        // 🐢 Lazy Eager Loading
        // We already have the "burger" ($question) in hand (thanks to the magic above).
        // Now, we tell the waiter: "Oh, btw, bring me the fries (answers) and the drink (user) too."
        //
        // Why? To avoid the "N+1 Problem" in the view.
        // Instead of making 1 database query for every single answer to find its author,
        // we load them all at once here. Efficient! ⚡
        $userId = 20;
        $question->load([
            'user',
            'category',
            'answers' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
                'comments' => fn ($query) => $query->with([
                    'user',
                    'hearts' => fn ($query) => $query->where('user_id', $userId),
                ]),
            ]),
            'comments' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
            ]),
            'hearts' => fn ($query) => $query->where('user_id', $userId),
        ]);

        // We return the view 'questions.show' (resources/views/questions/show.blade.php)
        // compact('question') creates an array like ['question' => $question] to send data to the view.
        return view('questions.show', compact('question'));
    }

    public function index(){
        $questions = Question::with([
            'user',
            'category',

        ])
        ->latest()
        ->paginate(24);

        return view('questions.index',[
            'questions'=>$questions,
        ]);
    }

    public function create(){
        $categories = Category::all();


        return view('questions.create', [
            'categories' => $categories,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
        ]);

        $question = Question::create([
            'user_id'      => 20,
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'description'  => $request->description,
        ]);

        return redirect()->route('questions.show', $question);
    }
    public function edit(Question $question){
        $categories = Category::all();
        return view('questions.edit',[
            'question' => $question,
            'categories' => $categories,
        ]);

    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'      => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        $question->update([
            'category_id' => $request->category_id,
            'title'  => $request->title,
            'description' =>$request->description,

        ]);
        return redirect()->route('questions.show', $question);

    }


    public function destroy(Question $question){

        $question->delete();
        return redirect()->route('home');
    }
}

