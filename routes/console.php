<?php

use App\Support\Demo;
use Illuminate\Support\Facades\Schedule;

// Cada visita de la demo puede cambiar los datos: amanecen siempre iguales.
if (Demo::enabled()) {
    Schedule::command('demo:reset')->dailyAt('03:00');
}
