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
        $baseClasses = 'inline-flex items-center justify-center font-semibold transition-all duration-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-dark-bg';
        
        $variants = [
            'primary' => 'bg-gradient-to-r from-purple-glow to-neon-blue text-white hover:shadow-glow-md',
            'secondary' => 'bg-dark-navy border border-purple-glow/50 text-gray-300 hover:bg-purple-glow/20',
            'outline' => 'border-2 border-neon-blue text-neon-blue hover:bg-neon-blue/10',
            'ghost' => 'text-gray-400 hover:text-neon-blue',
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