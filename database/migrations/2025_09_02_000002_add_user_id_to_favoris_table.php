<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('favoris', function (Blueprint $table) {
            if (!Schema::hasColumn('favoris', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
                $table->unique(['user_id', 'produit_id']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('favoris', function (Blueprint $table) {
            if (Schema::hasColumn('favoris', 'user_id')) {
                // Drop unique index by its conventional name
                $table->dropUnique('favoris_user_id_produit_id_unique');
                // Drop foreign key and column
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
