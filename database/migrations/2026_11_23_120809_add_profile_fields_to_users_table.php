<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_code', 20)->nullable()->unique()->after('username');
            $table->string('phone', 20)->nullable()->after('staff_code');
            $table->string('position', 50)->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['staff_code']);
            $table->dropColumn(['staff_code', 'phone', 'position']);
        });
    }
};