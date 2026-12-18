<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('user_settings', function (Blueprint $table) {
            // How much event currency this user has contributed to their event team
            $table->unsignedInteger('event_score')->default(0)->after('team_id');
        });

        // Backfill contributions for users currently on a team from the currency logs,
        // counting only event currency received since event currency was last cleared.
        $currencyId = DB::table('site_settings')->where('key', 'event_currency')->value('value');
        if (!$currencyId) {
            return;
        }

        $since = DB::table('admin_log')->where('action', 'Cleared Event Currency')->max('created_at');

        $userIds = DB::table('user_settings')->whereNotNull('team_id')->pluck('user_id');
        foreach ($userIds as $userId) {
            $contributed = DB::table('currencies_log')
                ->where('recipient_type', 'User')
                ->where('recipient_id', $userId)
                ->where('currency_id', $currencyId)
                ->where(function ($query) {
                    // Staff removals log the staff member as the recipient, so they aren't gains
                    $query->whereNull('log_type')->orWhere('log_type', '!=', 'Staff Removal');
                })
                ->when($since, function ($query) use ($since) {
                    $query->where('created_at', '>', $since);
                })
                ->sum('quantity');

            DB::table('user_settings')->where('user_id', $userId)->update(['event_score' => max(0, (int) $contributed)]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn('event_score');
        });
    }
};
