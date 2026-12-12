<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('participant_phone', 30)->nullable()->after('participant_name');
            $table->enum('session', ['Sesi 1', 'Sesi 2'])->nullable()->after('zone');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['participant_phone', 'session']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
    }
};
