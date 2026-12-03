<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0701_record', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('stylist_name');
            $table->boolean('retail_added')->default(false);
            $table->date('opened_on')->nullable();
            $table->date('due_on')->nullable();
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0701_record');
    }
};
