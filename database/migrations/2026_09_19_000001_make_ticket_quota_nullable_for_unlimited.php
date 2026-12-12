<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ticket_types', function (Blueprint $table) {
            $table->unsignedInteger('quota')->nullable()->change();
        });

        DB::table('ticket_types')->update(['quota' => null]);
    }

    public function down(): void
    {
        DB::table('ticket_types')->whereNull('quota')->update(['quota' => 500]);

        Schema::table('ticket_types', function (Blueprint $table) {
            $table->unsignedInteger('quota')->nullable(false)->change();
        });
    }
};
