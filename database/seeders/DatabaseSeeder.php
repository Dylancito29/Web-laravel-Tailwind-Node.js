<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Generates foundational testing and development data sequentially to map relations.
     *
     * @return void
     */
    public function run(): void
    {
        // 1. Create 20 random active users for system engagement.
        $users = User::factory(20)->create();

        // 2. Create the primary designated test user for developer login.
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // 3. Generate 4 global categories for questions.
        $categories = Category::factory()->count(4)->create();

        // 4. Generate 30 questions associating random existing users and random categories.
        $questions = Question::factory(30)->create([
            'user_id' => fn () => User::inRandomOrder()->first()->id,
            'category_id' => fn () => $categories->random()->id,
        ]);

        // 5. Generate 100 answers, associating them with a random question and a random user.
        $answers = Answer::factory(100)->create([
            'question_id'=> fn() => $questions-> random()->id,
            'user_id'=> fn () => $users->random()->id,
        ]);

        // 6. Generate 200 polymorphic comments exclusively targeting answers.
        Comment::factory(200)->create([
           'user_id'=> fn () => $users->random()->id,
           'commentable_id' => fn () => $answers->random()->id,
           'commentable_type' => Answer::class,
        ]);

        // 7. Generate 200 polymorphic comments exclusively targeting questions.
        Comment::factory(200)->create([
           'user_id'=> fn () => $users->random()->id,
           'commentable_id' => fn () => $questions->random()->id,
           'commentable_type' => Question::class,
        ]);
    }
}
