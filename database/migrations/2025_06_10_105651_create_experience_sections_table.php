<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experience_sections', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('heading');
            $table->text('paragraph1');
            $table->text('paragraph2');
            $table->string('experience_years');
            $table->string('events_hosted');
            $table->string('event_space');
            $table->string('guest_capacity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('experience_sections');
    }
};
