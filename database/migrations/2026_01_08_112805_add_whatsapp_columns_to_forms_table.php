<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->after('closed_message');
            $table->boolean('whatsapp_enabled')->default(false)->after('whatsapp_number');
        });
    }

    public function down()
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'whatsapp_enabled']);
        });
    }
};
