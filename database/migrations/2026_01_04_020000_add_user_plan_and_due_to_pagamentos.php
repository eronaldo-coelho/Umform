<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->foreignId('user_plan_id')->nullable()->after('user_id')->constrained('user_plans')->nullOnDelete();
            $table->timestamp('due_date')->nullable()->after('data_gerado')->comment('Prazo final para pagamento (29 dias)');
        });
    }

    public function down()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_plan_id');
            $table->dropColumn('due_date');
        });
    }
};
