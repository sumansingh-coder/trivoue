<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class Chipset extends Component
{
    public $images;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        // Get all files in public/images/chipsets
        $this->images = collect(File::files(public_path('images/chipsets')))
                        ->map(fn($file) => asset('images/chipsets/' . $file->getFilename()))
                        ->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.chipset');
    }
}
