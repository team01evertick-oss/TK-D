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
        Schema::table('tbl_blog', function (Blueprint $table) {
            $table->string('slug')->unique()->after('title');
            $table->text('short_description')->nullable()->after('description');
            $table->string('image');
            $table->json('images')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_blog', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'short_description',
                'image',
                'images'
            ]);
        });
    }
};
