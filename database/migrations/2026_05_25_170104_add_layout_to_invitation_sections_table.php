<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLayoutToInvitationSectionsTable extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_sections', function (Blueprint $table) {
            $table->string('layout', 50)->nullable()->after('section_key')->index();
        });
    }

    public function down(): void
    {
        Schema::table('invitation_sections', function (Blueprint $table) {
            $table->dropColumn('layout');
        });
    }
}

return new AddLayoutToInvitationSectionsTable();
