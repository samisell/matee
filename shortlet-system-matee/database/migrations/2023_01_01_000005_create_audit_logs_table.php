<?php

use Illuminate\Database\Capsule\Manager as Capsule;

class CreateAuditLogsTable
{
    public function up()
    {
        Capsule::schema()->create('audit_logs', function ($table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->nullable();
            $table->string('action');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Capsule::schema()->dropIfExists('audit_logs');
    }
}