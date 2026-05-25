<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAnimationToInvitationSectionsTable extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_sections', function (Blueprint $table) {
            $table->string('animation', 50)->nullable()->after('layout')->default('fade-up');
        });
    }

    public function down(): void
    {
        Schema::table('invitation_sections', function (Blueprint $table) {
            $table->dropColumn('animation');
        });
    }
}

return new AddAnimationToInvitationSectionsTable();
