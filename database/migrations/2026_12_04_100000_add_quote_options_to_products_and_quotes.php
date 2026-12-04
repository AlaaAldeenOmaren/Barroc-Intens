<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // machine or bean
            $table->string('type')->default('machine')->after('name');
        });

        Schema::table('quotes', function (Blueprint $table) {
            $table->foreignId('bean_product_id')->nullable()->after('product_id')->constrained('products');
            $table->unsignedTinyInteger('maintenance_visits_per_year')->nullable()->after('maintenance_contract');
        });
    }

    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bean_product_id');
            $table->dropColumn('maintenance_visits_per_year');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
