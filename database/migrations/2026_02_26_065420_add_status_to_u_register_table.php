<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('u_register', function (Blueprint $table) {
        $table->boolean('status')->default(1)->after('password');
    });
}

public function down()
{
    Schema::table('u_register', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}
};
