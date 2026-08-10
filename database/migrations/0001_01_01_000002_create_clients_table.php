<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('source')->default('Direct'); // Referral, Social, Cold Outreach, Direct
            $table->string('service')->nullable();       // What they need
            $table->text('remarks')->nullable();
            $table->string('status')->default('New Lead'); // New Lead, Follow Up, Offer Sent, Payment Done, Lost, On Hold
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('clients');
    }
};