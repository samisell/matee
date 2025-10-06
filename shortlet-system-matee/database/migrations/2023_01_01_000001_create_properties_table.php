<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreatePropertiesTable
{
    public function up()
    {
        Capsule::schema()->create('properties', function ($table) {
            $table->increments('id');
            $table->integer('owner_id')->unsigned();
            $table->string('title');
            $table->text('description');
            $table->string('address');
            $table->decimal('nightly_rate', 8, 2);
            $table->integer('min_nights')->default(1);
            $table->integer('max_nights')->default(30);
            $table->time('checkin_time');
            $table->time('checkout_time');
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('properties');
    }
}