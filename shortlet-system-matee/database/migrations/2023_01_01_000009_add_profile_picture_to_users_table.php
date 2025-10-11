<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Capsule\Manager as Capsule;

class AddProfilePictureToUsersTable extends Migration
{
    public function up()
    {
        Capsule::schema()->table('users', function (Blueprint $table) {
            $table->string('profile_picture')->nullable()->after('phone');
        });
    }

    public function down()
    {
        Capsule::schema()->table('users', function (Blueprint $table) {
            $table->dropColumn('profile_picture');
        });
    }
}