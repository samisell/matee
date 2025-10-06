<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreatePaymentsTable
{
    public function up()
    {
        Capsule::schema()->create('payments', function ($table) {
            $table->increments('id');
            $table->integer('booking_id')->unsigned();
            $table->string('gateway');
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->string('status');
            $table->json('gateway_response')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('payments');
    }
}