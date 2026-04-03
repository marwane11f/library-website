<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slider_books', function (Blueprint $table) {
            $table->string('custom_image')->nullable()->after('book_id');
            $table->string('custom_title')->nullable()->after('custom_image');
            $table->text('custom_description')->nullable()->after('custom_title');
        });
    }

    public function down(): void
    {
        Schema::table('slider_books', function (Blueprint $table) {
            $table->dropColumn(['custom_image', 'custom_title', 'custom_description']);
        });
    }
};
