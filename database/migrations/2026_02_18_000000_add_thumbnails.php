<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_thumbnail')->nullable()->after('image');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_photo_thumbnail')->nullable()->after('profile_photo_path');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('image_thumbnail');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_photo_thumbnail');
        });
    }
};
