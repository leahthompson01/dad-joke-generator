<?php

namespace App\Http\Controllers;

use App\Events\VoteCast;
use App\Http\Requests\StoreVoteRequest;
use App\Models\Joke;
use App\Models\Vote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class VoteController extends Controller
{
    public function index(): Response
    {
        $jokeCount = Joke::count();

        if ($jokeCount < 2) {
            // Try to seed jokes if none exist
            if ($jokeCount === 0) {
                Artisan::call('db:seed', ['--class' => 'JokeSeeder', '--force' => true]);
                $jokeCount = Joke::count();
            }

            if ($jokeCount < 2) {
                abort(500, 'Not enough jokes available. At least 2 jokes are required. Please run: php artisan db:seed --class=JokeSeeder');
            }
        }

        // Get two random jokes to compete
        $competingJokes = Joke::inRandomOrder()->withCount('votes')->take(2)->get();

        if ($competingJokes->count() !== 2) {
            abort(500, 'Not enough jokes available. At least 2 jokes are required.');
        }

        // Get leaderboard (all jokes sorted by votes)
        $leaderboard = Joke::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->orderBy('id')
            ->get();

        return Inertia::render('Voting', [
            'joke1' => [
                'id' => $competingJokes[0]->id,
                'text' => $competingJokes[0]->text,
                'votes' => $competingJokes[0]->votes_count,
            ],
            'joke2' => [
                'id' => $competingJokes[1]->id,
                'text' => $competingJokes[1]->text,
                'votes' => $competingJokes[1]->votes_count,
            ],
            'leaderboard' => $leaderboard->map(fn ($joke) => [
                'id' => $joke->id,
                'text' => $joke->text,
                'votes' => $joke->votes_count,
            ])->toArray(),
        ]);
    }

    public function store(StoreVoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $jokeId = $validated['joke_id'];
        $sessionId = $validated['session_id'];
        $currentJoke1Id = $validated['current_joke1_id'] ?? null;
        $currentJoke2Id = $validated['current_joke2_id'] ?? null;

        // Check if session_id already voted
        if (Vote::where('session_id', $sessionId)->exists()) {
            return redirect()->back()->withErrors([
                'vote' => 'You have already voted!',
            ]);
        }

        // Create vote
        Vote::create([
            'joke_id' => $jokeId,
            'session_id' => $sessionId,
        ]);

        // Determine winner - the joke that was voted for
        $winnerId = $jokeId;
        $loserId = ($currentJoke1Id == $jokeId) ? $currentJoke2Id : $currentJoke1Id;

        // Get winner (stays) and a new random opponent (excluding the winner and loser)
        $winner = Joke::withCount('votes')->find($winnerId);

        if (! $winner) {
            return redirect()->back()->withErrors([
                'vote' => 'Error: Winner joke not found.',
            ]);
        }

        // Get new opponent (excluding winner and loser)
        $newOpponent = Joke::where('id', '!=', $winnerId)
            ->where('id', '!=', $loserId)
            ->inRandomOrder()
            ->withCount('votes')
            ->first();

        // If no opponent found (edge case with only 2 jokes), use the loser
        if (! $newOpponent) {
            $newOpponent = Joke::withCount('votes')->find($loserId);
        }

        if (! $newOpponent) {
            return redirect()->back()->withErrors([
                'vote' => 'Error: Not enough jokes available.',
            ]);
        }

        // Get updated leaderboard
        $leaderboard = Joke::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->orderBy('id')
            ->get();

        // Broadcast vote update (with error handling)
        try {
            $broadcastData = [
                'joke1' => [
                    'id' => $winner->id,
                    'text' => $winner->text,
                    'votes' => $winner->votes_count,
                ],
                'joke2' => [
                    'id' => $newOpponent->id,
                    'text' => $newOpponent->text,
                    'votes' => $newOpponent->votes_count,
                ],
                'leaderboard' => $leaderboard->map(fn ($joke) => [
                    'id' => $joke->id,
                    'text' => $joke->text,
                    'votes' => $joke->votes_count,
                ])->toArray(),
            ];

            broadcast(new VoteCast($broadcastData));
        } catch (\Exception $e) {
            // Log error but don't fail the request
            Log::warning('Failed to broadcast vote: '.$e->getMessage());
        }

        return redirect()->back()->with('success', 'Vote cast successfully!');
    }

    public function next(): Response
    {
        // Get two random jokes to compete
        $competingJokes = Joke::inRandomOrder()->withCount('votes')->take(2)->get();

        if ($competingJokes->count() !== 2) {
            abort(500, 'Not enough jokes available. At least 2 jokes are required.');
        }

        // Get leaderboard (all jokes sorted by votes)
        $leaderboard = Joke::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->orderBy('id')
            ->get();

        return Inertia::render('Voting', [
            'joke1' => [
                'id' => $competingJokes[0]->id,
                'text' => $competingJokes[0]->text,
                'votes' => $competingJokes[0]->votes_count,
            ],
            'joke2' => [
                'id' => $competingJokes[1]->id,
                'text' => $competingJokes[1]->text,
                'votes' => $competingJokes[1]->votes_count,
            ],
            'leaderboard' => $leaderboard->map(fn ($joke) => [
                'id' => $joke->id,
                'text' => $joke->text,
                'votes' => $joke->votes_count,
            ])->toArray(),
        ]);
    }
}
