<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('classname', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('time');
            $table->string('days');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('classname');
    }
};
