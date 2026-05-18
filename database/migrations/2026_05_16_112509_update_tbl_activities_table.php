<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('tbl_activities', function (Blueprint $table) {

            $table->string('slug')->unique()->after('title');

            $table->text('short_description')->nullable()->after('description');

            $table->json('images')->nullable()->after('image');

        });
    }

    public function down(): void
    {
        Schema::table('tbl_activities', function (Blueprint $table) {

            $table->dropColumn([
                'slug',
                'short_description',
                'images'
            ]);

        });
    }
};
