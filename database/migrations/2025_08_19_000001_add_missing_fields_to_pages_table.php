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
        Schema::table('pages', function (Blueprint $table) {
            // Campos para personalização visual
            $table->string('subtitle')->nullable()->after('title');
            $table->text('custom_text')->nullable()->after('description');
            $table->string('music_title')->nullable()->after('custom_sections');
            $table->string('music_artist')->nullable()->after('music_title');
            $table->string('music_file')->nullable()->after('music_artist');
            $table->string('music_url')->nullable()->after('music_file');
            $table->string('created_by')->nullable()->after('music_url');
            
            // Campos para cores do tema
            $table->json('theme_colors')->nullable()->after('theme');
            $table->string('theme_font')->default('Poppins')->after('theme_colors');
            $table->string('theme_class')->nullable()->after('theme_font');
            
            // Campos para configurações avançadas
            $table->boolean('show_floating_hearts')->default(true)->after('settings');
            $table->boolean('show_decorative_elements')->default(true)->after('show_floating_hearts');
            $table->string('background_style')->default('gradient')->after('show_decorative_elements');
            $table->json('gallery_settings')->nullable()->after('background_style');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'custom_text', 
                'music_title',
                'music_artist',
                'music_file',
                'music_url',
                'created_by',
                'theme_colors',
                'theme_font',
                'theme_class',
                'show_floating_hearts',
                'show_decorative_elements',
                'background_style',
                'gallery_settings'
            ]);
        });
    }
};

