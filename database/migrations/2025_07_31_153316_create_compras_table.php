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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proveedor_id')->constrained('proveedors')->onDelete('cascade'); // Assuming 'proveedor_id' is a foreign key referencing the 'proveedores' table
            $table->date('fecha'); // Date of the purchase
            $table->decimal('total', 10, 2); // Total amount of the purchase
            $table->string('estado', 255); // Unique invoice number
            $table->text('observaciones')->nullable(); // Observations or notes about the purchase
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
