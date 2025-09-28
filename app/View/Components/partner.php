<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class partner extends Component
{
    public $images;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->images = collect(File::files(public_path('images/partners')))
                        ->map(fn($file) => asset('images/partners/' . $file->getFilename()))
                        ->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.partner');
    }
}
