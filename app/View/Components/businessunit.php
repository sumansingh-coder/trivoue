<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class businessunit extends Component
{
    public $images;
    /**
     * Create a new component instance.
     */
     public function __construct()
    {
        // Get all files in public/images/chipsets
        $this->images = collect(File::files(public_path('images/businessunit')))
                        ->map(fn($file) => asset('images/businessunit/' . $file->getFilename()))
                        ->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.business-unit');
    }
}
