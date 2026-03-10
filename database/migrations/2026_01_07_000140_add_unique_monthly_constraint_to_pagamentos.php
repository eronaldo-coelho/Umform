<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->unsignedInteger('billing_year')->nullable()->after('user_plan_id');
            $table->unsignedTinyInteger('billing_month')->nullable()->after('billing_year');
            $table->unique(['user_plan_id','billing_year','billing_month'], 'unique_monthly_payment');
        });
    }

    public function down()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->dropUnique('unique_monthly_payment');
            $table->dropColumn(['billing_year','billing_month']);
        });
    }
};
