<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-lab', function () {
    $this->info('ЛПР №18 — каталог мягких игрушек');
});
