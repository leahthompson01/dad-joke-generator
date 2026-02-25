<?php

namespace Database\Seeders;

use App\Models\Joke;
use Illuminate\Database\Seeder;

class JokeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jokes = [
            'Why don\'t scientists trust atoms? Because they make up everything!',
            'I told my wife she was drawing her eyebrows too high. She looked surprised.',
            'Why did the scarecrow win an award? He was outstanding in his field!',
            'I\'m reading a book about anti-gravity. It\'s impossible to put down!',
            'Did you hear about the mathematician who\'s afraid of negative numbers? He\'ll stop at nothing to avoid them!',
            'Why don\'t eggs tell jokes? They\'d crack each other up!',
            'I don\'t trust stairs. They\'re always up to something.',
            'What do you call a fake noodle? An impasta!',
            'Why did the math book look so sad? Because it had too many problems!',
            'What\'s the best thing about Switzerland? I don\'t know, but the flag is a big plus!',
            'I used to be a baker, but I couldn\'t make enough dough.',
            'Why don\'t scientists trust atoms? Because they make up everything!',
            'What do you call a bear with no teeth? A gummy bear!',
            'Why did the coffee file a police report? It got mugged!',
            'What do you call a nosy pepper? Jalapeño business!',
            'Why don\'t skeletons fight each other? They don\'t have the guts!',
            'What do you call a sleeping bull? A bulldozer!',
            'Why did the tomato turn red? Because it saw the salad dressing!',
            'What\'s a ninja\'s favorite type of shoes? Sneakers!',
            'Why don\'t programmers like nature? It has too many bugs!',
            'What do you call a factory that makes okay products? A satisfactory!',
            'Why did the scarecrow win an award? He was outstanding in his field!',
            'What do you call a bear with no teeth? A gummy bear!',
            'Why don\'t eggs tell jokes? They\'d crack each other up!',
            'I don\'t trust stairs. They\'re always up to something.',
            'What do you call a fake noodle? An impasta!',
            'Why did the math book look so sad? Because it had too many problems!',
            'What\'s the best thing about Switzerland? I don\'t know, but the flag is a big plus!',
            'I used to be a baker, but I couldn\'t make enough dough.',
            'Why don\'t scientists trust atoms? Because they make up everything!',
            'What do you call a bear with no teeth? A gummy bear!',
            'Why did the coffee file a police report? It got mugged!',
            'What do you call a nosy pepper? Jalapeño business!',
            'Why don\'t skeletons fight each other? They don\'t have the guts!',
            'What do you call a sleeping bull? A bulldozer!',
            'Why did the tomato turn red? Because it saw the salad dressing!',
            'What\'s a ninja\'s favorite type of shoes? Sneakers!',
            'Why don\'t programmers like nature? It has too many bugs!',
            'What do you call a factory that makes okay products? A satisfactory!',
            'Why did the scarecrow win an award? He was outstanding in his field!',
            'What do you call a bear with no teeth? A gummy bear!',
            'Why don\'t eggs tell jokes? They\'d crack each other up!',
            'I don\'t trust stairs. They\'re always up to something.',
            'What do you call a fake noodle? An impasta!',
            'Why did the math book look so sad? Because it had too many problems!',
            'What\'s the best thing about Switzerland? I don\'t know, but the flag is a big plus!',
            'I used to be a baker, but I couldn\'t make enough dough.',
            'Why don\'t scientists trust atoms? Because they make up everything!',
            'What do you call a bear with no teeth? A gummy bear!',
            'Why did the coffee file a police report? It got mugged!',
        ];

        foreach ($jokes as $jokeText) {
            Joke::firstOrCreate(['text' => $jokeText]);
        }
    }
}
