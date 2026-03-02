<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Models\Question;
use Illuminate\Support\Facades\Route;

// 🚦 ROUTES: The Map of Your Website
// Think of this file as the concierge at a building entrance.
// It decides which "Controller" (Office) handles each "URL" (Visitor request).

// 1. The Home Route (GET /)
// "If someone visits the main door ('/'), send them to the PageController's 'home' office."
// ->name('home'): Giving routes names is great! It's like giving a nickname to a location.
// In your code, you can just say route('home') instead of remembering the URL.
Route::get('/', [PageController::class, 'home'])->name('home');

// 2. The Question Detail Route (GET /questions/{question})
// {question} is a WILDCARD or PARAMETER.
// If someone visits /questions/5, Laravel grabs "5".
//
// 🔑 KEY CONCEPT: Route Model Binding
// Because we used `{question}` here, and `show(Question $question)` in the controller,
// Laravel AUTOMATICALLY finds the Question with ID=5 for us. Magic! 🎩
Route::get('questions', [QuestionController::class,'index'])->name('questions.index');
Route::get('questions/create',[QuestionController::class,'create'])->name('questions.create');
Route::post('questions',[QuestionController::class,'store'])->name('questions.store');
Route::get('questions/edit/{question}',[QuestionController::class,'edit'])->name('questions.edit');
Route::put('questions/{question}',[QuestionController::class,'update'])->name('questions.update');
Route::get('questions/{question}', [QuestionController::class, 'show'])->name('questions.show');

// Route to handle submitting a new answer to a specific question
// 📝 ANSWER ROUTES
// POST request to store a new answer for a specific question.
// The {question} parameter uses Route Model Binding to automatically fetch the Question model.
Route::post('questions/{question}/answers', [AnswerController::class, 'store'])->name('answers.store');

// Changed from POST to DELETE to follow RESTful conventions
Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

// 3. Authenticated Routes
// These routes are protected by a bouncer (Middleware).
// Only users with an ID badge (Logged in) can pass.

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
