<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The plain index that MySQL keeps for the coach_user_id foreign key.
     */
    private const FOREIGN_KEY_INDEX = 'teams_coach_user_id_foreign';

    /**
     * Run the migrations: a user can coach only one team.
     *
     * The unique index also serves the foreign key, so a remaining plain index is redundant.
     */
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->unique('coach_user_id');
        });

        if (Schema::hasIndex('teams', self::FOREIGN_KEY_INDEX)) {
            Schema::table('teams', function (Blueprint $table) {
                $table->dropIndex(self::FOREIGN_KEY_INDEX);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * The foreign key needs an index, so a plain index must exist before the unique one goes.
     */
    public function down(): void
    {
        if (! Schema::hasIndex('teams', self::FOREIGN_KEY_INDEX)) {
            Schema::table('teams', function (Blueprint $table) {
                $table->index('coach_user_id', self::FOREIGN_KEY_INDEX);
            });
        }

        Schema::table('teams', function (Blueprint $table) {
            $table->dropUnique(['coach_user_id']);
        });
    }
};
