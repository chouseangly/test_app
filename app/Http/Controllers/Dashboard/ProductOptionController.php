<?php

/**
 * NexoPOS Controller
 *
 * @since  6.x
 **/

namespace App\Http\Controllers\Dashboard;

use App\Crud\ProductOptionCrud;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\DashboardController;
use App\Models\ProductCategory;
use App\Models\ProductOption;
use App\Services\DateService;
use App\Services\ProductOptionService;
use Exception;
use Illuminate\Http\Request;

class ProductOptionController extends DashboardController
{
    public function __construct(
        protected ProductOptionService $productOptionService,
        protected DateService $dateService
    ) {
        // ...
    }

    public function get( $id = null )
    {
        if ( ! empty( $id ) ) {
            $option = ProductOption::find( $id );
            if ( ! $option instanceof ProductOption ) {
                throw new Exception( __( 'Unable to find the option using the provided identifier' ) );
            }

            return $option;
        }

        return ProductOption::get();
    }

    /**
     * try to delete a option using the provided
     * id
     *
     * @param number id
     * @return json
     */
    public function delete( $id )
    {
        $option = ProductOption::find( $id );

        if ( $option instanceof ProductOption ) {

            $option->delete();

            return [
                'status' => 'success',
                'message' => __( 'The option has been deleted.' ),
            ];
        }

        throw new NotFoundException( __( 'Unable to find the option using the provided identifier.' ) );
    }

    /**
     * create a option using the provided
     * form data
     *
     * @param request
     * @return json
     */
    public function post( Request $request ) // must be a specific form request with a validation
    {

        $fields = $request->only( [ 'name', 'slug', 'label' ] );
        if ( empty( $fields ) ) {
            throw new NotFoundException( __( 'Unable to proceed. The request doesn\'t provide enough data which could be handled' ) );
        }

        $option = new ProductOption;

        foreach ( $fields as $name => $field ) {
            $option->$name = $field;
        }

        $option->save();

        return [
            'status' => 'success',
            'message' => __( 'The option has been correctly saved' ),
            'data' => compact( 'option' ),
        ];
    }

    /**
     * edit existing option using
     * the provided ID
     *
     * @param int option id
     * @return json
     */
    public function put( $id, Request $request ) // must use a specific request which include a validation
    {
        $option = ProductOption::find( $id );
        if ( ! $option instanceof ProductOption ) {
            throw new NotFoundException( __( 'Unable to find the option using the provided identifier' ) );
        }

        $fields = $request->only( [ 'name', 'slug', 'label' ] );
        if ( empty( $fields ) ) {
            throw new NotFoundException( __( 'Unable to proceed. The request doesn\'t provide enough data which could be handled' ) );
        }

        foreach ( $fields as $name => $field ) {
            $option->$name = $field;
        }

        $option->save();

        return [
            'status' => 'success',
            'message' => __( 'The option has been updated' ),
            'data' => compact( 'option' ),
        ];
    }

    /**
     * Get Model Schema
     * which describe the field expected on post/put
     * requests
     *
     * @return json
     */
    public function schema()
    {
        return [
            'name' => 'string',
            'slug' => 'string',
            'label' => 'string',
        ];
    }

    public function listOptions()
    {
        return ProductOptionCrud::table();
    }

    public function createOption()
    {
        return ProductOptionCrud::form();
    }

    /**
     * Edit an existing option
     */
    public function editOption( ProductOption $option )
    {
        return ProductOptionCrud::form( $option );
    }

    /**
     * Manage option values
     */
    public function manageOptionValues( ProductOption $option )
    {
        return $this->productOptionService->manageOptionValuesPopup( $option );
    }

    /**
     * Get option values by option ID
     */
    public function getOptionValues( $optionId )
    {
        $option = ProductOption::find( $optionId );
        if ( ! $option instanceof ProductOption ) {
            throw new NotFoundException( __( 'Unable to find the values using the provided identifier' ) );
        }

        $optionValues = $option->optionValues()->get();

        return [
            'status' => 'success',
            'message' => 'The list of option values',
            'data' => compact('optionValues'),
        ];
    }
}
