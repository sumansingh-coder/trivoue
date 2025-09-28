<div class="bg-sky-100 py-4">
    <div 
        x-data="{
            scrollStep: 1,
            init() {
                const container = this.$refs.scrollContainer;
                const scrollWidth = container.scrollWidth / 2; // Halfway (original set)
                
                setInterval(() => {
                    container.scrollLeft += this.scrollStep;

                    // If we've scrolled past one full set, reset back
                    if (container.scrollLeft >= scrollWidth) {
                        container.scrollLeft = 0;
                    }
                }, 20);
            }
        }" 
        class="relative w-full overflow-hidden"
    >

        <div 
            x-ref="scrollContainer" 
            class="flex gap-8 px-2 py-4 overflow-x-auto scrollbar-hide"
        >
            <!-- Original images -->
            @foreach($images as $image)
                <div class="flex-shrink-0 w-32 h-32 hover:scale-105 transition-transform duration-300">
                    <img src="{{ $image }}" alt="Chipset" class="w-full h-full object-contain">
                </div>
            @endforeach

            <!-- Duplicate images (for smooth looping) -->
            @foreach($images as $image)
                <div class="flex-shrink-0 w-32 h-32 hover:scale-105 transition-transform duration-300">
                    <img src="{{ $image }}" alt="Chipset" class="w-full h-full object-contain">
                </div>
            @endforeach
        </div>
    </div>
</div>

<script src="//unpkg.com/alpinejs" defer></script>
