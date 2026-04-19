<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('matricule', 30)->unique()->nullable();
            $table->foreign('matricule')->references('matricule')->on('students')->onDelete('restrict');
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('filiere', 20);
            $table->string('pseudo', 50)->nullable();
            $table->string('role', 20)->default('student');
            $table->json('preferences')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('banned_until')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'first_name',
            'last_name',
            'filiere',
            'pseudo',
            'role',
            'preferences',
            'is_active',
            'banned_until',
        ]);
    });
}
    };
