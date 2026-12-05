<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('courses', 'user_id')) {
            return;
        }
        // Workshop instructions require removing pre-ownership courses first.
        // Do not silently delete existing records.
        if (DB::table('courses')->exists()) {
            throw new RuntimeException('Back up and remove existing courses before adding course ownership, or use a new database.');
        }
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('courses', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
    }
};
