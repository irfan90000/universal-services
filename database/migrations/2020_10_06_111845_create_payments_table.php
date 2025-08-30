<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->double('amount')->nullable();
            $table->double('cash_office')->nullable();
            $table->double('cash_bank')->nullable();
            $table->double('bank_transfer')->nullable();
            $table->double('cheque')->nullable();
            $table->string('type')->nullable();
            $table->dateTime('date_paid')->nullable();
            $table->string('paid_by')->nullable();
            $table->string('received_by')->nullable();
            $table->string('tran_id')->nullable();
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
        Schema::dropIfExists('payments');
    }
}
