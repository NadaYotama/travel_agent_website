<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('subtotal_price', 14, 2)->default(0)->after('total_price');
            $table->decimal('discount_amount', 14, 2)->default(0)->after('subtotal_price');
            $table->decimal('tax_amount', 14, 2)->default(0)->after('discount_amount');
            $table->decimal('tax_rate', 5, 2)->default(0)->after('tax_amount');
        });

        DB::table('bookings')->update([
            'subtotal_price' => DB::raw('total_price'),
        ]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['subtotal_price', 'discount_amount', 'tax_amount', 'tax_rate']);
        });
    }
};
