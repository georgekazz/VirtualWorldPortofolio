<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // nullable ώστε να μη χαλάσουν τα υπάρχοντα projects
            $table->string('author_first_name')->nullable();
            $table->string('author_last_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['author_first_name', 'author_last_name']);
        });
    }
};
