<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('desk_id')->constrained()->cascadeOnDelete();
        $table->string('user_name');
        $table->date('date');
        $table->time('start_time');
        $table->time('end_time');
        $table->timestamps();
    });
}
};