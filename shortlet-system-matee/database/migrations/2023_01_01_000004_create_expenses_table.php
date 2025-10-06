<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreateExpensesTable
{
    public function up()
    {
        Capsule::schema()->create('expenses', function ($table) {
            $table->increments('id');
            $table->integer('property_id')->unsigned();
            $table->integer('agent_id')->unsigned();
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->string('category');
            $table->string('receipt_path')->nullable();
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('property_id')->references('id')->on('properties')->onDelete('cascade');
            $table->foreign('agent_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('expenses');
    }
}