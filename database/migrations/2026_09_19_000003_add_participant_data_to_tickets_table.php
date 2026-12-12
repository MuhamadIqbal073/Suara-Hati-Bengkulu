<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('participant_name')->nullable()->after('order_id');
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('participant_name');
            $table->enum('zone', ['Laki-laki', 'Perempuan'])->nullable()->after('gender');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['participant_name', 'gender', 'zone']);
        });
    }
};
