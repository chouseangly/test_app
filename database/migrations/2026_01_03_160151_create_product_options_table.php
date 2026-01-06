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
        Schema::create('product_options', function (Blueprint $table) {
            $table->id();
            $table->integer('author')->unsigned();
            $table->string('slug')->nullable();
            $table->string('name')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_option_values', function (Blueprint $table) {
            $table->id();
            $table->integer('product_option_id')->unsigned();
            $table->string('name')->nullable();
            $table->tinyInteger('position')->default(0);
            $table->timestamps();

            $table->index('product_option_id');
        });

        Schema::create('product_option_value_variants', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id')->unsigned();
            $table->integer('product_option_value_id')->unsigned();
            $table->timestamps();

            $table->index('product_id');
            $table->index('product_option_value_id');
        });

        Schema::table('nexopos_products', function (Blueprint $table) {
            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_options');
        Schema::dropIfExists('product_option_values');
        Schema::dropIfExists('product_option_value_variants');
        Schema::table('nexopos_products', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
        });
    }
};
