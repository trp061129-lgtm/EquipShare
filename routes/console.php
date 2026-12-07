<?php

use App\Services\LoanService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marca como 'overdue' os empréstimos ativos cuja data prevista de entrega já passou
Artisan::command('loans:mark-overdue', function (LoanService $loanService) {
    $count = $loanService->markOverdueLoans();
    $this->info("{$count} empréstimo(s) marcado(s) como em atraso.");
})->purpose('Marca os empréstimos fora do prazo como em atraso');

// Corre de hora a hora (requer "php artisan schedule:work" ou o scheduler do Laravel Cloud)
Schedule::command('loans:mark-overdue')->hourly();
