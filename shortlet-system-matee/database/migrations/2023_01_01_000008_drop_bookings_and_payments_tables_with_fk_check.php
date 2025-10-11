<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class DropBookingsAndPaymentsTablesWithFkCheck
{
    public function up()
    {
        Capsule::statement('SET FOREIGN_KEY_CHECKS=0;');
        Capsule::schema()->dropIfExists('bookings');
        Capsule::schema()->dropIfExists('payments');
        Capsule::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    public function down()
    {
        //
    }
}