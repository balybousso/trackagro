<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->decimal('prix_paye', 10, 2)->nullable()->after('description');
            $table->string('lieu_incident')->nullable()->after('prix_paye');
            $table->string('point_de_vente')->nullable()->after('lieu_incident');
            $table->string('etape_concernee')->nullable()->after('point_de_vente');
        });
    }

    public function down(): void
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->dropColumn(['prix_paye', 'lieu_incident', 'point_de_vente', 'etape_concernee']);
        });
    }
};
