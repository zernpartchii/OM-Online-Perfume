<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('city')->nullable()->after('address');
            $table->string('province')->nullable()->after('city');
            $table->string('postal_code', 20)->nullable()->after('province');
            $table->text('delivery_notes')->nullable()->after('postal_code');
            $table->decimal('subtotal', 10, 2)->nullable()->after('total_items');
            $table->decimal('shipping_fee', 10, 2)->default(0)->after('subtotal');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->rememberToken();
        });

        // Phone numbers were stored as integers, which drops the leading zero of
        // local numbers (09xx...). Store them as text instead. Existing values are kept.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY phone VARCHAR(20) NULL DEFAULT NULL");
            DB::statement("ALTER TABLE orders MODIFY phone VARCHAR(20) NOT NULL");
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['city', 'province', 'postal_code', 'delivery_notes', 'subtotal', 'shipping_fee']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('remember_token');
        });
    }
};
