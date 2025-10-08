<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create("approver_setup", function (Blueprint $table) {
            $table->increments("id");
            // $table->unsignedInteger("approver_id")->index();
            // $table
            //     ->foreign("approver_id")
            //     ->references("id")
            //     ->on("user");
            // $table->string("approver_name");

            $table->string("charging_id");
            $table->string("charging_code");
            $table->string("charging_name");

            $table->string("company_id");
            $table->string("company_code");
            $table->string("company_name");

            $table->string("business_unit_id");
            $table->string("business_unit_code");
            $table->string("business_unit_name");

            $table->string("department_id");
            $table->string("department_code");
            $table->string("department_name");

            $table->string("department_unit_id");
            $table->string("department_unit_code");
            $table->string("department_unit_name");

            $table->string("sub_unit_id");
            $table->string("sub_unit_code");
            $table->string("sub_unit_name");

            $table->string("location_id");
            $table->string("location_code");
            $table->string("location_name");

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists("approver_setup");
    }
};
