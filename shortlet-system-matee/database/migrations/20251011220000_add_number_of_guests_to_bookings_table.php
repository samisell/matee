<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Capsule\Manager as Capsule;

class AddNumberOfGuestsToBookingsTable extends Migration
{
    public function up()
    {
        Capsule::schema()->table('bookings', function (Blueprint $table) {
            $table->integer('number_of_guests')->after('status');
        });
    }

    public function down()
    {
        Capsule::schema()->table('bookings', function (Blueprint $table) {
            $table->dropColumn('number_of_guests');
        });
    }
}