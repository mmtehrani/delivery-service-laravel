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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name');
            $table->string('sender_mobile', 11);
            $table->text('sender_address');
            $table->string('sender_postal_code')->nullable();
            $table->string('receiver_name');
            $table->string('receiver_mobile', 11);
            $table->text('receiver_address');
            $table->string('receiver_postal_code')->nullable();
            $table->float('parcel_weight')->unsigned();
            $table->string('barcode', 10)->unique();
            $table->enum('status', [
                'Registered',
                'PickedUp',
                'Sorted',
                'Dispatched',
                'Delivered'
            ])->default('Registered')->index();
            $table->index(['barcode', 'status']);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
