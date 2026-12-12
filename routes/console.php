<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:ticketing', function () {
    $this->comment('Suara Hati Bengkulu Ticketing System');
})->purpose('Display ticketing application information');
