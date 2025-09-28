<div x-data="{ current: 0, slides: {{ json_encode($slides) }} }" 
     x-init="setInterval(() => current = (current + 1) % slides.length, 5000)" 
     class="relative w-full overflow-hidden max-w-screen">

    <template x-for="(slide, index) in slides" :key="index">
        <img 
            :src="slide" 
            x-show="current === index" 
            class="w-full max-h-[600px] object-cover transition-opacity duration-700"
        >
    </template>

    <!-- Minimal arrows (optional) -->
    <button @click="current = (current - 1 + slides.length) % slides.length" 
            class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-white/50 p-2 rounded-full shadow-sm text-black text-xl">
        ‹
    </button>
    <button @click="current = (current + 1) % slides.length" 
            class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-white/50 p-2 rounded-full shadow-sm text-black text-xl">
        ›
    </button>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
