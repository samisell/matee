<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreatePaymentsTable
{
    public function up()
    {
        Capsule::schema()->dropIfExists('payments');
        Capsule::schema()->create('payments', function ($table) {
            $table->bigIncrements('id');
            $table->bigInteger('booking_id')->unsigned();
            $table->string('gateway');
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->string('status');
            $table->json('gateway_response')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('payments');
    }
}