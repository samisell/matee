<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class AddForeignKeysToPaymentsAndBookingsTables
{
    public function up()
    {
        Capsule::schema()->table('payments', function ($table) {
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });

        Capsule::schema()->table('bookings', function ($table) {
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('set null');
        });
    }

    public function down()
    {
        Capsule::schema()->table('payments', function ($table) {
            $table->dropForeign(['booking_id']);
        });

        Capsule::schema()->table('bookings', function ($table) {
            $table->dropForeign(['payment_id']);
        });
    }
}