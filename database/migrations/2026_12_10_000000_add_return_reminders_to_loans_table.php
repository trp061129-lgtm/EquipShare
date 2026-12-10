<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Registo dos avisos de devolução enviados por email,
     * para cada aviso só ser enviado uma vez por empréstimo.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('status');      // Aviso "devolução nas próximas 24 h"
            $table->timestamp('overdue_notified_at')->nullable()->after('reminder_sent_at'); // Aviso "empréstimo em atraso"
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['reminder_sent_at', 'overdue_notified_at']);
        });
    }
};
