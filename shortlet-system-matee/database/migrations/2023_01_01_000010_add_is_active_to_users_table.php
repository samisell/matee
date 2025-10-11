<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddIsActiveToUsersTable extends Migration
{
    public function up()
    {
        Capsule::schema()->table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(0)->after('password');
        });
    }

    public function down()
    {
        Capsule::schema()->table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
}