<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->string('file_type'); 
            $table->string('file_path'); 
            $table->string('original_name'); 
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('documents'); }
};