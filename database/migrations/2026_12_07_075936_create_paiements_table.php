
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reparation_id')
                ->constrained('reparations')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->decimal('montant', 10, 2);
            $table->string('mode_paiement', 50);
            $table->string('reference', 150)->nullable();
            $table->date('date_paiement');
            $table->text('observation')->nullable();

            $table->timestamps();

            $table->index('date_paiement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
