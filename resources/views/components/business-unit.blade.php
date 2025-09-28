<div class="w-full flex flex-col gap-4">
    @foreach($images as $image)
        <div class="w-full rounded-lg shadow overflow-hidden">
            <img 
                src="{{ $image }}" 
                alt="Protocol" 
                class="w-full max-h-1/2"
            >
        </div>
    @endforeach
</div>
