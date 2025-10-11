<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreateBookingsTable
{
    public function up()
    {
        Capsule::schema()->dropIfExists('bookings');
        Capsule::schema()->create('bookings', function ($table) {
            $table->bigIncrements('id');
            $table->bigInteger('property_id')->unsigned();
            $table->bigInteger('guest_id')->unsigned()->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('pending');
            $table->bigInteger('payment_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade');
            $table->foreign('guest_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('bookings');
    }
}