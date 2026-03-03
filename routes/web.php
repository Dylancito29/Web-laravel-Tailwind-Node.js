<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Models\Question;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PageController::class, 'home'])->name('home');

// Forum routes (Questions)
Route::get('questions', [QuestionController::class,'index'])->name('questions.index');
Route::get('questions/create',[QuestionController::class,'create'])->name('questions.create')->middleware('auth');
Route::post('questions',[QuestionController::class,'store'])->name('questions.store')->middleware('auth');
Route::get('questions/edit/{question}',[QuestionController::class,'edit'])->name('questions.edit')->middleware('auth');
Route::put('questions/{question}',[QuestionController::class,'update'])
    ->name('questions.update')
    ->middleware('auth','can:update,question');
Route::get('questions/{question}', [QuestionController::class, 'show'])->name('questions.show');

// Route to handle submitting a new answer to a specific question
// 📝 ANSWER ROUTES
// POST request to store a new answer for a specific question.
// The {question} parameter uses Route Model Binding to automatically fetch the Question model.
Route::post('questions/{question}/answers', [AnswerController::class, 'store'])->name('answers.store')->middleware('auth');

// Changed from POST to DELETE to follow RESTful conventions
Route::delete('questions/{question}', [QuestionController::class, 'destroy'])
    ->name('questions.destroy')
    ->middleware('auth','can:delete,question');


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
