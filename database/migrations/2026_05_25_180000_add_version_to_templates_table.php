<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVersionToTemplatesTable extends Migration
{
    public function up(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->string('version', 20)->default('1.0.0')->after('status');
            $table->text('changelog')->nullable()->after('version');
        });
    }

    public function down(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->dropColumn(['version', 'changelog']);
        });
    }
}

return new AddVersionToTemplatesTable();
