<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class DropBookingsTable
{
    public function up()
    {
        Capsule::schema()->dropIfExists('bookings');
    }

    public function down()
    {
        // You can define a down method here if you want to be able to revert the migration.
    }
}