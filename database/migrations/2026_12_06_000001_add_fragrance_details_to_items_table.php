<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * All new attributes are optional: the storefront only shows what has been supplied.
     */
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('item');
            $table->string('gender', 20)->nullable()->after('brand');
            $table->string('concentration', 20)->nullable()->after('gender');
            $table->unsignedSmallInteger('size_ml')->nullable()->after('concentration');
            $table->string('fragrance_family', 50)->nullable()->after('size_ml');
            $table->decimal('original_price', 10, 2)->nullable()->after('price');
            $table->text('top_notes')->nullable();
            $table->text('heart_notes')->nullable();
            $table->text('base_notes')->nullable();
            $table->string('scent_character')->nullable();
            $table->string('longevity')->nullable();
            $table->string('sillage')->nullable();
            $table->string('occasion')->nullable();
            $table->string('season')->nullable();
            $table->string('origin')->nullable();
            $table->json('gallery')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_exclusive')->default(false);

            $table->index('brand');
            $table->index('gender');
            $table->index('fragrance_family');
        });

        // The two seeded products: fill only what their own packaging shows
        // (concentration and size are printed on the boxes; gender comes from
        // the existing description). Nothing else is assumed.
        DB::table('items')->where('id', 1)->where('item', 'Red Rose')->whereNull('concentration')->update([
            'brand' => 'Kasaruolan',
            'gender' => 'women',
            'concentration' => 'EDP',
            'size_ml' => 50,
        ]);
        DB::table('items')->where('id', 2)->where('item', 'Black Rose')->whereNull('concentration')->update([
            'gender' => 'men',
            'concentration' => 'EDP',
            'size_ml' => 90,
        ]);
        DB::table('items')->whereNull('created_at')->update(['created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['brand']);
            $table->dropIndex(['gender']);
            $table->dropIndex(['fragrance_family']);
            $table->dropColumn([
                'brand', 'gender', 'concentration', 'size_ml', 'fragrance_family', 'original_price',
                'top_notes', 'heart_notes', 'base_notes', 'scent_character', 'longevity', 'sillage',
                'occasion', 'season', 'origin', 'gallery', 'is_featured', 'is_exclusive',
            ]);
        });
    }
};
