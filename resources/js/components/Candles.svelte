<script lang="ts">
    let { count = 2 }: { count?: number } = $props();
</script>

<div class="flex justify-center items-end gap-2 mb-4">
    {#each Array(count) as _, i}
        <div class="flex flex-col items-center">
            <!-- Candle -->
            <div class="relative">
                <!-- Candle stick -->
                <div class="w-1 h-8 bg-amber-900 mx-auto"></div>
                <!-- Flame -->
                <div class="absolute -top-2 left-1/2 -translate-x-1/2">
                    <div class="relative w-3 h-4">
                        <!-- Outer flame -->
                        <div
                            class="absolute inset-0 bg-yellow-400 rounded-full animate-pulse"
                            style="animation-duration: 1s; animation-delay: {i * 0.2}s;"
                        ></div>
                        <!-- Inner flame -->
                        <div
                            class="absolute inset-0 bg-orange-500 rounded-full scale-75 animate-pulse"
                            style="animation-duration: 0.8s; animation-delay: {i * 0.2 + 0.1}s;"
                        ></div>
                        <!-- Core -->
                        <div
                            class="absolute inset-0 bg-red-500 rounded-full scale-50 animate-pulse"
                            style="animation-duration: 0.6s; animation-delay: {i * 0.2 + 0.2}s;"
                        ></div>
                    </div>
                </div>
            </div>
        </div>
    {/each}
</div>

<style>
    @keyframes flicker {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        25% {
            opacity: 0.8;
            transform: scale(0.95);
        }
        50% {
            opacity: 0.9;
            transform: scale(1.05);
        }
        75% {
            opacity: 0.85;
            transform: scale(0.98);
        }
    }
    
    .animate-pulse {
        animation: flicker 1s ease-in-out infinite;
    }
</style>
