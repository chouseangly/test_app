<?php

use App\Models\Permission;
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
        $category = Permission::firstOrNew( [ 'namespace' => 'nexopos.create.products-options' ] );
        $category->name = __( 'Create Products Options' );
        $category->namespace = 'nexopos.create.products-options';
        $category->description = __( 'Let the user create products options.' );
        $category->save();

        $category = Permission::firstOrNew( [ 'namespace' => 'nexopos.delete.products-options' ] );
        $category->name = __( 'Delete Products Options' );
        $category->namespace = 'nexopos.delete.products-options';
        $category->description = __( 'Let the user delete products options.' );
        $category->save();

        $category = Permission::firstOrNew( [ 'namespace' => 'nexopos.update.products-options' ] );
        $category->name = __( 'Update Products Options' );
        $category->namespace = 'nexopos.update.products-options';
        $category->description = __( 'Let the user update products options.' );
        $category->save();

        $category = Permission::firstOrNew( [ 'namespace' => 'nexopos.read.products-options' ] );
        $category->name = __( 'Read Products Options' );
        $category->namespace = 'nexopos.read.products-options';
        $category->description = __( 'Let the user read products options.' );
        $category->save();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
