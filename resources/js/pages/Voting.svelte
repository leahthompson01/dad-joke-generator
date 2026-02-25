<script lang="ts">
    import { onMount, onDestroy } from 'svelte';
    import { Form, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import BirthdayCake from '@/components/BirthdayCake.svelte';
    import Candles from '@/components/Candles.svelte';
    
    interface Joke {
        id: number;
        text: string;
        votes: number;
    }
    
    interface Props {
        joke1: Joke;
        joke2: Joke;
        leaderboard: Joke[];
    }

    let { joke1: initialJoke1, joke2: initialJoke2, leaderboard: initialLeaderboard }: Props = $props();

    let joke1 = $state<Joke>(initialJoke1);
    let joke2 = $state<Joke>(initialJoke2);
    let leaderboard = $state<Joke[]>(initialLeaderboard);
    let sessionId = $state<string>('');
    let hasVoted = $state(false);
    let selectedJoke: number | null = $state(null);
    let confettiFn: any = null;
    
    function generateUUID(): string {
        if (typeof crypto !== 'undefined' && crypto.randomUUID) {
            return crypto.randomUUID();
        }
        // Fallback UUID v4 generator
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            const r = Math.random() * 16 | 0;
            const v = c === 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }
    
    onMount(async () => {
        // Dynamically import confetti
        try {
            const confettiModule = await import('canvas-confetti');
            confettiFn = confettiModule.default || confettiModule;
        } catch (e) {
            console.warn('Failed to load confetti:', e);
        }
        
        // Get or create session ID
        const storedSessionId = sessionStorage.getItem('voting_session_id');
        const storedHasVoted = sessionStorage.getItem('has_voted') === 'true';
        
        if (storedSessionId) {
            sessionId = storedSessionId;
            hasVoted = storedHasVoted;
        } else {
            sessionId = generateUUID();
            sessionStorage.setItem('voting_session_id', sessionId);
            hasVoted = false;
        }

        // Listen for vote updates via Echo
        if (typeof window !== 'undefined' && (window as any).Echo) {
            (window as any).Echo.channel('voting').listen('.vote.cast', (data: {
                joke1: { id: number; text: string; votes: number };
                joke2: { id: number; text: string; votes: number };
                leaderboard: Array<{ id: number; text: string; votes: number }>;
            }) => {
                // Update competing jokes (winner stays, new opponent)
                joke1 = data.joke1;
                joke2 = data.joke2;
                
                // Update leaderboard with new data
                leaderboard = data.leaderboard;
            });
        }
    });

    onDestroy(() => {
        if (typeof window !== 'undefined' && (window as any).Echo) {
            (window as any).Echo.leave('voting');
        }
    });

    function triggerConfetti() {
        if (!confettiFn) {
            console.warn('Confetti not loaded yet');
            import('canvas-confetti').then((module) => {
                confettiFn = module.default || module;
                triggerConfetti();
            }).catch((e) => {
                console.error('Failed to load confetti:', e);
            });
            return;
        }
        
        const duration = 3000;
        const animationEnd = Date.now() + duration;
        const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

        function randomInRange(min: number, max: number) {
            return Math.random() * (max - min) + min;
        }

        const interval: NodeJS.Timeout = setInterval(function () {
            const timeLeft = animationEnd - Date.now();

            if (timeLeft <= 0) {
                return clearInterval(interval);
            }

            const particleCount = 50 * (timeLeft / duration);
            confettiFn({
                ...defaults,
                particleCount,
                origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 },
            });
            confettiFn({
                ...defaults,
                particleCount,
                origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 },
            });
        }, 250);
    }

    function handleVote(jokeId: number) {
        if (hasVoted) {
            return;
        }
        selectedJoke = jokeId;
    }
    
    function handleVoteSuccess() {
        hasVoted = true;
        sessionStorage.setItem('has_voted', 'true');
        // Trigger confetti after successful vote
        setTimeout(() => {
            triggerConfetti();
        }, 100);
    }
    
    function goToNextJoke() {
        // Reset voting state for new joke pair
        hasVoted = false;
        selectedJoke = null;
        sessionStorage.removeItem('has_voted');
        router.visit('/next', {
            preserveState: false,
            preserveScroll: false,
        });
    }

    const totalVotes = $derived(joke1.votes + joke2.votes);
    const joke1Percentage = $derived(totalVotes > 0 ? Math.round((joke1.votes / totalVotes) * 100) : 0);
    const joke2Percentage = $derived(totalVotes > 0 ? Math.round((joke2.votes / totalVotes) * 100) : 0);
</script>

<AppHead title="Dad Joke Voting">
    <meta name="description" content="Vote for your favorite dad joke!" />
</AppHead>

<div class="min-h-screen bg-gradient-to-br from-pink-100 via-yellow-50 to-purple-100 py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-yellow-500 mb-4">
                🎉 Vote for Your Favorite Dad Joke! 🎉
            </h1>
            <BirthdayCake />
            <Candles count={2} />
        </div>

        <!-- Competing Jokes -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Joke 1 Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 transform transition-all hover:scale-105">
                <div class="bg-gradient-to-br from-pink-400 to-purple-500 rounded-xl p-6 mb-6">
                    <h2 class="text-2xl font-bold text-white mb-4 text-center">Joke #1</h2>
                    <p class="text-white text-lg leading-relaxed text-center">{joke1.text}</p>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600 font-semibold">Votes:</span>
                        <span class="text-3xl font-bold text-pink-600">{joke1.votes}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div
                            class="bg-gradient-to-r from-pink-500 to-purple-500 h-4 rounded-full transition-all duration-500"
                            style="width: {joke1Percentage}%"
                        ></div>
                    </div>
                    <p class="text-sm text-gray-500 mt-1 text-right">{joke1Percentage}%</p>
                </div>

                <Form
                    method="post"
                    action="/votes"
                    on:submit={() => handleVote(joke1.id)}
                    on:success={() => handleVoteSuccess()}
                >
                    <input type="hidden" name="joke_id" value={joke1.id} />
                    <input type="hidden" name="current_joke1_id" value={joke1.id} />
                    <input type="hidden" name="current_joke2_id" value={joke2.id} />
                    <input type="hidden" name="session_id" value={sessionId} />
                    <button
                        type="submit"
                        disabled={hasVoted}
                        class="w-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold py-4 px-6 rounded-xl hover:from-pink-600 hover:to-purple-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all transform hover:scale-105 active:scale-95 shadow-lg"
                    >
                        {#if hasVoted && selectedJoke === joke1.id}
                            ✅ You Voted!
                        {:else if hasVoted}
                            Already Voted
                        {:else}
                            🎂 Vote for This Joke!
                        {/if}
                    </button>
                </Form>
            </div>

            <!-- Joke 2 Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 transform transition-all hover:scale-105">
                <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl p-6 mb-6">
                    <h2 class="text-2xl font-bold text-white mb-4 text-center">Joke #2</h2>
                    <p class="text-white text-lg leading-relaxed text-center">{joke2.text}</p>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600 font-semibold">Votes:</span>
                        <span class="text-3xl font-bold text-orange-600">{joke2.votes}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div
                            class="bg-gradient-to-r from-yellow-500 to-orange-500 h-4 rounded-full transition-all duration-500"
                            style="width: {joke2Percentage}%"
                        ></div>
                    </div>
                    <p class="text-sm text-gray-500 mt-1 text-right">{joke2Percentage}%</p>
                </div>

                <Form
                    method="post"
                    action="/votes"
                    on:submit={() => handleVote(joke2.id)}
                    on:success={() => handleVoteSuccess()}
                >
                    <input type="hidden" name="joke_id" value={joke2.id} />
                    <input type="hidden" name="current_joke1_id" value={joke1.id} />
                    <input type="hidden" name="current_joke2_id" value={joke2.id} />
                    <input type="hidden" name="session_id" value={sessionId} />
                    <button
                        type="submit"
                        disabled={hasVoted}
                        class="w-full bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-bold py-4 px-6 rounded-xl hover:from-yellow-600 hover:to-orange-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all transform hover:scale-105 active:scale-95 shadow-lg"
                    >
                        {#if hasVoted && selectedJoke === joke2.id}
                            ✅ You Voted!
                        {:else if hasVoted}
                            Already Voted
                        {:else}
                            🎂 Vote for This Joke!
                        {/if}
                    </button>
                </Form>
            </div>
        </div>

        <!-- Leaderboard -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">
                🏆 Leaderboard - Watch Rankings Update in Real-Time! 🏆
            </h2>
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="text-left py-3 px-4 font-bold text-gray-700">Rank</th>
                                <th class="text-left py-3 px-4 font-bold text-gray-700">Joke</th>
                                <th class="text-right py-3 px-4 font-bold text-gray-700">Votes</th>
                            </tr>
                        </thead>
                        <tbody>
                            {#each leaderboard as joke, index (joke.id)}
                                {@const rank = index + 1}
                                {@const isCompeting = joke.id === joke1.id || joke.id === joke2.id}
                                <tr class="border-b border-gray-100 hover:bg-pink-50 transition-colors {isCompeting ? 'bg-yellow-50 font-semibold' : ''}">
                                    <td class="py-4 px-4">
                                        <span class="text-lg font-bold {rank <= 3 ? 'text-yellow-500' : 'text-gray-600'}">
                                            {rank === 1 ? '🥇' : rank === 2 ? '🥈' : rank === 3 ? '🥉' : `#${rank}`}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-2">
                                            {#if isCompeting}
                                                <span class="text-yellow-500">⚔️</span>
                                            {/if}
                                            <span class="text-gray-800">{joke.text}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <span class="text-xl font-bold text-purple-600">{joke.votes}</span>
                                    </td>
                                </tr>
                            {/each}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Total Votes Display -->
        <div class="text-center space-y-4">
            <div class="inline-block bg-white rounded-xl px-8 py-4 shadow-lg">
                <p class="text-gray-600 text-lg">
                    Total Votes: <span class="font-bold text-2xl text-purple-600">{totalVotes}</span>
                </p>
            </div>
            
            {#if hasVoted}
                <div>
                    <button
                        on:click={goToNextJoke}
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold py-4 px-8 rounded-xl hover:from-purple-600 hover:to-pink-600 transition-all transform hover:scale-105 active:scale-95 shadow-lg text-lg"
                    >
                        🎂 New Matchup 🎂
                    </button>
                </div>
            {/if}
        </div>
    </div>
</div>
