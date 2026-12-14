
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appareil_id')
                ->constrained('appareils')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('description_panne');
            $table->text('diagnostic')->nullable();
            $table->text('travail_effectue')->nullable();

            $table->string('statut', 30)->default('recu');

            $table->date('date_depot');
            $table->date('date_fin_prevue')->nullable();
            $table->date('date_fin_reelle')->nullable();

            $table->decimal('cout_estime', 10, 2)->default(0);
            $table->decimal('cout_final', 10, 2)->nullable();

            $table->timestamps();

            $table->index('statut');
            $table->index('date_depot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparations');
    }
};
