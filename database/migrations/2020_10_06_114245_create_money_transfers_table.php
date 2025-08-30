<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMoneyTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('money_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->decimal('amount_sent', 10, 2)->nullable();
            $table->decimal('inc_charge', 10, 2)->nullable();
            $table->decimal('rate', 10, 2)->nullable();
            $table->string('type')->nullable();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('surname')->nullable();
            $table->string('relation')->nullable();
            $table->string('rel_title')->nullable();
            $table->string('rel_first_name')->nullable();
            $table->string('rel_middle_name')->nullable();
            $table->string('rel_surname')->nullable();
            $table->string('bank')->nullable();
            $table->string('branch')->nullable();
            $table->string('sort_code')->nullable();
            $table->string('account_no')->nullable();
            $table->string('collection_station')->nullable();
            $table->string('receiver_tel')->nullable();
            $table->decimal('amount_rs', 10, 2)->nullable();
            $table->string('reason')->nullable();
            $table->text('special_instructions')->nullable();
            $table->date('date')->nullable();
            $table->decimal('cash_in_office', 10, 2)->nullable();
            $table->decimal('cash_in_bank', 10, 2)->nullable();
            $table->decimal('bank_tranfer', 10, 2)->nullable();
            $table->decimal('cheque', 10, 2)->nullable();
            $table->decimal('total_out_standing', 10, 2)->nullable();
            $table->boolean('regular')->nullable();
            $table->boolean('nxt_day')->nullable();
            $table->decimal('nxt_day_charge', 10, 2)->nullable();
            $table->string('supplier')->nullable();
            $table->string('method')->nullable();
            $table->string('pins')->nullable();
            $table->decimal('supplier_rate', 10, 2)->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('money_transfers');
    }
}
