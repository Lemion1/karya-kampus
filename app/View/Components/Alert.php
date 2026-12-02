<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public function __construct(
        public string $type = 'info',
        public ?string $title = null,
    ) {}

    public function colorClasses(): string
    {
        return match ($this->type) {
            'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
            'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
            'danger', 'error' => 'border-rose-200 bg-rose-50 text-rose-800',
            default => 'border-indigo-200 bg-indigo-50 text-indigo-800',
        };
    }

    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
