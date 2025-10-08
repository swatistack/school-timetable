<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up()
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->string('grade')->default('Grade 1');
            $table->string('day'); // e.g., MON, TUE
            $table->string('period'); // e.g., 9:25-10:05
            $table->string('subject');
            $table->string('teacher_name')->nullable();
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('timetables');
    }
};