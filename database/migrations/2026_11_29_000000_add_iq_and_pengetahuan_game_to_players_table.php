<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * IQ PEMAIN: 70–150 | Pengetahuan Game: 60–100.
     * Nilai di-generate sekali saat personel dibuat / di-backfill, lalu tidak pernah diubah.
     */
    public function up(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->unsignedSmallInteger('iq')->default(100)->after('winrate');
            $table->unsignedTinyInteger('pengetahuan_game')->default(80)->after('iq');
        });

        // Backfill sekali untuk personel yang sudah ada.
        DB::table('players')->chunkById(200, function ($players) {
            foreach ($players as $player) {
                DB::table('players')->where('id', $player->id)->update([
                    'iq' => random_int(70, 150),
                    'pengetahuan_game' => random_int(60, 100),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn(['iq', 'pengetahuan_game']);
        });
    }
};
