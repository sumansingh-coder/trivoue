<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class Carousel extends Component
{
    public $slides;

    /**
     * Create a new component instance.
     */
   public function __construct()
    {
        // Get all images in public/images/slides
        $this->slides = collect(File::files(public_path('images/slides')))
                    ->map(fn($file) => asset('images/slides/' . $file->getFilename()))
                    ->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.carousel');
    }
}
