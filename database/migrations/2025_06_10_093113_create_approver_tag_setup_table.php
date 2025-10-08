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
        Schema::create("approver_tag_setup", function (Blueprint $table) {
            $table->increments("id");
            $table->string("set_up_id");
            $table->unsignedInteger("approver_id")->index();
            $table
                ->foreign("approver_id")
                ->references("id")
                ->on("user");
            $table->string("approver_name");
            $table->string("charging_id");
            $table->string("charging_code");
            $table->string("charging_name");
            $table->softDeletes();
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
        Schema::dropIfExists("approver_tag_setup");
    }
};
