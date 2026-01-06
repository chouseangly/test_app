<?php

namespace App\Services;

use App\Models\ProductOption;

class ProductOptionService
{
    /**
     * get speicifc option using
     * the provided id
     *
     * @param int option id
     * @return ProductOption|false
     */
    public function get( $id )
    {
        $option = ProductOption::find( $id );
        if ( ! $option instanceof ProductOption ) {
            return false;
        }

        return $option;
    }

    /**
     * Get a specific option using
     * a defined slug
     *
     * @param  string               $slug
     * @return ProductOption|null
     */
    public function getUsingSlug( $slug )
    {
        return ProductOption::where( 'slug', $slug )->first();
    }

    /**
     * create a single option and store
     * it on the database
     *
     * @param array details
     * @return array
     */
    public function create( $data, ?ProductOption $productOption = null )
    {
        $option = $productOption === null ? new ProductOption : $productOption;
        $option->slug = $data[ 'slug' ];
        $option->name = $data[ 'name' ];
        $option->label = $data[ 'label' ];
        $option->save();

        return [
            'status' => 'success',
            'message' => __( 'The option has been created' ),
            'data' => compact( 'option' ),
        ];
    }

    public function manageOptionValuesPopup( ProductOption $option )
    {
        return view( 'nexo::dashboard.products.product-option-values-manage-popup', compact( 'option' ) )->render();
    }
}
