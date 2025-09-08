<?php

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public $stats = [];
    public $chartData = [];
    public $users = [];

    public function mount()
    {
        // Cards de ejemplo
        $this->stats = [
            ['title' => 'Usuarios', 'value' => 1200],
            ['title' => 'Ventas', 'value' => 340],
            ['title' => 'Ingresos', 'value' => '€12,500'],
        ];

        // Datos para gráfica
        $this->chartData = [
            'labels' => ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo'],
            'values' => [50, 70, 120, 90, 150],
        ];

        // Usuarios dummy
        $this->users = [
            ['name' => 'Juan Pérez', 'email' => 'juan@example.com'],
            ['name' => 'Ana López', 'email' => 'ana@example.com'],
            ['name' => 'Carlos Ruiz', 'email' => 'carlos@example.com'],
        ];
    }

    public function render()
    {
        return view('livewire.dashboard')
          ->layout('layouts.app');
    }
}
