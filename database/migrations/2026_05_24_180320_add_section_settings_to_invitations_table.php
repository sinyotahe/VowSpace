<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->date('rsvp_deadline')->nullable()->after('maps_embed_url');
            $table->string('rsvp_message')->nullable()->after('rsvp_deadline');
            $table->boolean('rsvp_show_food_preference')->default(true)->after('rsvp_message');
            $table->boolean('rsvp_show_guest_count')->default(true)->after('rsvp_show_food_preference');

            $table->string('wishes_title')->default('Wishes & Doa')->after('rsvp_show_guest_count');
            $table->boolean('wishes_moderation')->default(false)->after('wishes_title');

            $table->string('bank_name')->nullable()->after('wishes_moderation');
            $table->string('bank_account')->nullable()->after('bank_name');
            $table->string('bank_holder')->nullable()->after('bank_account');

            $table->text('footer_text')->nullable()->after('bank_holder');
            $table->string('copyright_text')->nullable()->after('footer_text');
            $table->string('footer_bg_color')->default('bg-gray-900')->after('copyright_text');

            $table->string('groom_parents')->nullable()->after('footer_bg_color');
            $table->string('bride_parents')->nullable()->after('groom_parents');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn([
                'rsvp_deadline', 'rsvp_message', 'rsvp_show_food_preference', 'rsvp_show_guest_count',
                'wishes_title', 'wishes_moderation',
                'bank_name', 'bank_account', 'bank_holder',
                'footer_text', 'copyright_text', 'footer_bg_color',
                'groom_parents', 'bride_parents',
            ]);
        });
    }
};
