<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public $variant;
    public $size;
    public $type;
    
    public function __construct($variant = 'primary', $size = 'md', $type = 'button')
    {
        $this->variant = $variant;
        $this->size = $size;
        $this->type = $type;
    }
    
    public function classes()
    {
        $baseClasses = 'inline-flex items-center justify-center font-semibold transition-all duration-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white';
        
        $variants = [
            'primary' => 'bg-gradient-to-r from-green-500 to-purple-600 text-white hover:shadow-lg',
            'secondary' => 'bg-white border border-gray-200 text-gray-700 hover:bg-gradient-to-r hover:from-green-50 hover:to-purple-50',
            'outline' => 'border-2 border-green-500 text-green-600 hover:bg-green-50',
            'ghost' => 'text-gray-600 hover:text-green-600',
            'danger' => 'bg-red-600 text-white hover:bg-red-700',
            'success' => 'bg-green-600 text-white hover:bg-green-700',
            'warning' => 'bg-yellow-500 text-white hover:bg-yellow-600',
        ];
        
        $sizes = [
            'sm' => 'px-3 py-1.5 text-sm',
            'md' => 'px-4 py-2 text-base',
            'lg' => 'px-6 py-3 text-lg',
        ];
        
        return $baseClasses . ' ' . ($variants[$this->variant] ?? $variants['primary']) . ' ' . ($sizes[$this->size] ?? $sizes['md']);
    }
    
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}