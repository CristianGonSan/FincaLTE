<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('"Si puedes imaginarlo, puedes programarlo." - Alejandro Taboada/Programación ATS - Q.E.P.D. (1997-2019).');
})->purpose('Mostrar una frase inspiradora');
