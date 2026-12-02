<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('model_applications', function (Blueprint $table) {
            $table->text('terms_snapshot')->nullable()->after('terms_version');
        });
    }

    public function down(): void
    {
        Schema::table('model_applications', function (Blueprint $table) {
            $table->dropColumn('terms_snapshot');
        });
    }
};
