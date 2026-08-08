<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etapes_tracabilite', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained('produits')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type_etape'); // production, transport, distribution, vente
            $table->string('localisation');
            $table->text('description')->nullable();
            $table->timestamp('date_etape');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etapes_tracabilite');
    }
};
