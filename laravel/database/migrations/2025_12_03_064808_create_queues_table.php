<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('queues', function (Blueprint $table) {
        $table->id();
        $table->integer('number');            // nomor
        $table->enum('status', ['waiting', 'calling', 'done'])
              ->default('waiting');           // status
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
