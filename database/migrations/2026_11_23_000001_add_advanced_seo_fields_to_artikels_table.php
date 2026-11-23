<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artikels', function (Blueprint $table) {
            $table->string('focus_keyword', 100)->nullable()->after('meta_description');
            $table->string('meta_keywords', 255)->nullable()->after('focus_keyword');
            $table->string('canonical_url', 255)->nullable()->after('meta_keywords');
            $table->boolean('noindex')->default(false)->after('canonical_url');
            $table->string('cover_alt', 150)->nullable()->after('gambar');
            $table->string('cover_caption', 255)->nullable()->after('cover_alt');
            $table->string('og_image', 255)->nullable()->after('cover_caption');
            $table->json('references')->nullable()->after('faq');
            $table->timestamp('content_updated_at')->nullable()->after('published_at');
        });
    }

    public function down(): void
    {
        Schema::table('artikels', function (Blueprint $table) {
            $table->dropColumn([
                'focus_keyword',
                'meta_keywords',
                'canonical_url',
                'noindex',
                'cover_alt',
                'cover_caption',
                'og_image',
                'references',
                'content_updated_at',
            ]);
        });
    }
};
