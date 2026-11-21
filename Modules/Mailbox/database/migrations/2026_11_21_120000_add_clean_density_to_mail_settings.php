<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Mail like Gmail (owner 2026-11-21): Spam and Trash deleted after N days (30 like Gmail, 0 = never) and the list density. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mail_settings', function (Blueprint $t) {
            if (!Schema::hasColumn('mail_settings', 'spam_days')) {
                $t->unsignedSmallInteger('spam_days')->default(30);
                $t->unsignedSmallInteger('trash_days')->default(30);
                $t->string('density', 12)->default('default');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mail_settings', fn (Blueprint $t) => $t->dropColumn(['spam_days', 'trash_days', 'density']));
    }
};
