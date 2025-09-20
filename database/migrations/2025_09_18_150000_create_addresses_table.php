<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('full_name');
            $table->string('phone');
            $table->integer('province_id');
            $table->string('province_name');
            $table->integer('district_id');
            $table->string('district_name');
            $table->integer('ward_id');
            $table->string('ward_name');
            $table->text('street_address');
            $table->string('postal_code')->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};


