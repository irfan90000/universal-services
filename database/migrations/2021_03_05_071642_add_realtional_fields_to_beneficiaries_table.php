<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRealtionalFieldsToBeneficiariesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('relation')->nullable()->after('surname');
            $table->string('rel_title')->nullable()->after('relation');
            $table->string('rel_first_name')->nullable()->after('rel_title');;
            $table->string('rel_middle_name')->nullable()->after('rel_first_name');;
            $table->string('rel_surname')->nullable()->after('rel_middle_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn('relation');
            $table->dropColumn('rel_title');
            $table->dropColumn('rel_first_name');
            $table->dropColumn('rel_middle_name');
            $table->dropColumn('rel_surname');
        });
    }
}
