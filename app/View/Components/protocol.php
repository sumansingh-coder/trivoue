<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\View\Component;

class Protocol extends Component
{
    public $images;

    public function __construct()
    {
        $this->images = collect(File::files(public_path('images/protocols')))
                        ->map(fn($file) => asset('images/protocols/' . $file->getFilename()))
                        ->toArray();
    }

    public function render(): View|Closure|string
    {
        return view('components.protocol');
    }
}
