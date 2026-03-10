<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->text('qr_code')->nullable()->after('external_response');
            $table->longText('qr_code_base64')->nullable()->after('qr_code');
        });
    }

    public function down()
    {
        Schema::table('pagamentos', function (Blueprint $table) {
            $table->dropColumn(['qr_code', 'qr_code_base64']);
        });
    }
};
