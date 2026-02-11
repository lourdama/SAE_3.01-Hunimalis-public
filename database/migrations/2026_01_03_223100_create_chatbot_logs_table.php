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
    Schema::create('chatbot_logs', function (Blueprint $table) {
        $table->id();
        $table->string('session_id')->nullable(); // Pour distinguer les utilisateurs
        $table->text('question');                 // La question posée
        $table->string('matched_keyword')->nullable(); // Le mot-clé trouvé (ou null)
        $table->boolean('success');               // true = réponse trouvée, false = fallback
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
    }
};
