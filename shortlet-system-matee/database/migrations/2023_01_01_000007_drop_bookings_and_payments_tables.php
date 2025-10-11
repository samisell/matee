<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class DropBookingsAndPaymentsTables
{
    public function up()
    {
        Capsule::schema()->dropIfExists('bookings');
        Capsule::schema()->dropIfExists('payments');
    }

    public function down()
    {
        //
    }
}