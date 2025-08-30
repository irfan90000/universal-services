<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsTypesToPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('cash_office', 10, 2)->nullable()->change();
            $table->decimal('cash_bank', 10, 2)->nullable()->change();
            $table->decimal('bank_transfer', 10, 2)->nullable()->change();
            $table->decimal('cheque', 10, 2)->nullable()->change();
            $table->decimal('amount', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->double('cash_office')->nullable()->change();
            $table->double('cash_bank')->nullable()->change();
            $table->double('bank_transfer')->nullable()->change();
            $table->double('cheque')->nullable()->change();
            $table->double('amount')->nullable()->change();
        });
    }
}
