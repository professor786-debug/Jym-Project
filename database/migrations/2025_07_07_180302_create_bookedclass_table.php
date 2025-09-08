<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookedclass', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->string('user_name');
            $table->string('user_email');
            $table->timestamps();

            $table->foreign('class_id')->references('id')->on('classname')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('bookedclass');
    }
};
