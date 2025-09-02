<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('account_token_fb')->nullable()->after('profile_picture');
            $table->string('pages_id')->nullable();
            $table->string('access_token_ig')->nullable();
            $table->string('account_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('account_token_fb');
            $table->dropColumn('pages_id');
            $table->dropColumn('access_token_ig');
            $table->dropColumn('account_id');
        });
    }
};
