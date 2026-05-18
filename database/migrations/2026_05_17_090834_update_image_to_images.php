<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. add new json column
        Schema::table('tbl_certificate', function (Blueprint $table) {
            $table->json('images')->nullable()->after('image');
        });

        // 2. migrate old image into json array
        $certificates = DB::table('tbl_certificate')->get();

        foreach ($certificates as $certificate) {

            DB::table('tbl_certificate')
                ->where('id', $certificate->id)
                ->update([
                    'images' => json_encode([
                        $certificate->image
                    ])
                ]);
        }

        // 3. remove old single image column
        Schema::table('tbl_certificate', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // restore old image column
        Schema::table('tbl_certificate', function (Blueprint $table) {
            $table->string('image')->nullable();
        });

        // move first json image back
        $certificates = DB::table('tbl_certificate')->get();

        foreach ($certificates as $certificate) {

            $images = json_decode($certificate->images, true);

            DB::table('tbl_certificate')
                ->where('id', $certificate->id)
                ->update([
                    'image' => $images[0] ?? null
                ]);
        }

        // remove json column
        Schema::table('tbl_certificate', function (Blueprint $table) {
            $table->dropColumn('images');
        });
    }
};
