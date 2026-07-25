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
            Schema::table('users', function (Blueprint $table) {
                // Ini adalah perintah untuk menambahkan kolom 'role'
                // Default-nya 'ikm', ditaruh setelah kolom 'password'
                $table->string('role')->default('ikm')->after('password');
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::table('users', function (Blueprint $table) {
                // Ini perintah untuk menghapus kolom 'role' jika kita 'rollback'
                $table->dropColumn('role');
            });
        }
    };