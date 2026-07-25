<?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::create('profiles', function (Blueprint $table) {
                $table->id(); // Kolom id (Primary Key)
                
                // Ini adalah Foreign Key yang terhubung ke tabel 'users'
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                
                // Ini adalah kolom-kolom dari formulir "Lengkapi Profil"
                $table->string('nama_lengkap');
                $table->string('nik', 16)->unique(); // NIK harus unik
                $table->string('phone_number', 20);
                $table->string('tempat_lahir');
                $table->date('tanggal_lahir');
                $table->enum('jenis_kelamin', ['Pria', 'Wanita']);
                $table->text('alamat_lengkap');
                
                $table->timestamps(); // Kolom created_at dan updated_at
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::dropIfExists('profiles');
        }
    };
