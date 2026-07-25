<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('business_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->onDelete('cascade');
            $table->string('bentuk_usaha')->nullable();
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('gender');
            $table->string('education')->nullable();
            $table->string('contact');
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('business_category');
            $table->json('address_data');
            $table->json('employee_data');
            $table->year('established_year')->nullable();
            $table->decimal('investment_value', 15, 2)->nullable();
            $table->json('kube_data')->nullable();
            $table->json('product_data')->nullable();
            $table->json('permit_data')->nullable();
            $table->json('material_data')->nullable();
            $table->json('equipment_data')->nullable();
            $table->json('history_data')->nullable();
            $table->json('hki_data')->nullable();
            $table->text('problems')->nullable();
            $table->text('development_needs')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('business_details'); }
};