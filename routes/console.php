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

// Avisa por email quem tem de devolver nas próximas 24 h ou já está em atraso (cada aviso só uma vez)
Artisan::command('loans:send-reminders', function (LoanService $loanService) {
    $sent = $loanService->sendReturnReminders();
    $this->info("{$sent['due']} aviso(s) de devolução próxima e {$sent['overdue']} de atraso enviados.");
})->purpose('Envia os avisos de devolução por email');

// Correm de hora a hora (requer "php artisan schedule:work" ou o scheduler do Laravel Cloud).
// Os avisos correm 5 minutos depois, para já apanharem os empréstimos acabados de marcar em atraso.
Schedule::command('loans:mark-overdue')->hourly();
Schedule::command('loans:send-reminders')->hourlyAt(5);
