<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHospitalAppointmentsTable extends Migration
{
    public function up()
    {
        Schema::create('hospital_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_member_id')->constrained()->onDelete('cascade');
            $table->string('hospital_name');
            $table->date('appointment_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hospital_appointments');
    }
}
