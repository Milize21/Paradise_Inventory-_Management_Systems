<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('division_id')->nullable()->after('email')->constrained('divisions')->nullOnDelete();
        });

        // User lama tanpa divisi (mis. akun admin bawaan) -> masuk divisi Admin
        $adminDivisionId = DB::table('divisions')->where('slug', 'admin')->value('id');

        if ($adminDivisionId) {
            DB::table('users')->whereNull('division_id')->update(['division_id' => $adminDivisionId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('division_id');
        });
    }
};
