<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreateBookingsTable
{
    public function up()
    {
        Capsule::schema()->create('bookings', function ($table) {
            $table->increments('id');
            $table->integer('property_id')->unsigned();
            $table->integer('guest_id')->unsigned()->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('pending');
            $table->integer('payment_id')->unsigned()->nullable();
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