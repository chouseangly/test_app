<?php

namespace App\Crud;

use App\Models\ProductOption;
use App\Services\CrudEntry;
use App\Services\CrudService;
use App\Services\UsersService;
use Illuminate\Http\Request;
use TorMorten\Eventy\Facades\Events as Hook;

class ProductOptionCrud extends CrudService
{
    /**
     * Define the autoload status
     */
    const AUTOLOAD = true;

    /**
     * Define the identifier
     */
    const IDENTIFIER = 'ns.products-options';

    /**
     * define the base table
     */
    protected $table = 'product_options';

    /**
     * base route name
     */
    protected $mainRoute = 'ns.products-options';

    /**
     * Define namespace
     *
     * @param  string
     */
    protected $namespace = 'ns.products-options';

    /**
     * Model Used
     */
    protected $model = ProductOption::class;

    /**
     * Adding relation
     */
    public $relations = [
        // [ 'nexopos_users as user', 'nexopos_products_categories.author', '=', 'user.id' ],
        // 'leftJoin' => [
        //     [ 'nexopos_products_categories as parent', 'nexopos_products_categories.parent_id', '=', 'parent.id' ],
        // ],
    ];

    protected $pick = [
        // 'user' => [ 'username' ],
        // 'parent' => [ 'name' ],
    ];

    protected $permissions = [
        'create' => 'nexopos.create.products-options',
        'read' => 'nexopos.read.products-options',
        'update' => 'nexopos.update.products-options',
        'delete' => 'nexopos.delete.products-options',
    ];

    /**
     * Define where statement
     *
     * @var array
     **/
    protected $listWhere = [];

    /**
     * Define where in statement
     *
     * @var array
     */
    protected $whereIn = [];

    /**
     * Fields which will be filled during post/put
     */
    public $fillable = [];

    /**
     * Define Constructor
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Return the label used for the crud
     * instance
     *
     * @return array
     **/
    public function getLabels()
    {
        return [
            'list_title' => __( 'Option Products List' ),
            'list_description' => __( 'Display all option products.' ),
            'no_entry' => __( 'No option products has been registered' ),
            'create_new' => __( 'Add a new option product' ),
            'create_title' => __( 'Create a new option product' ),
            'create_description' => __( 'Register a new option product and save it.' ),
            'edit_title' => __( 'Edit option product' ),
            'edit_description' => __( 'Modify  Option Product.' ),
            'back_to_list' => __( 'Return to Option Products' ),
        ];
    }

    /**
     * Check whether a feature is enabled
     *
     **/
    public function isEnabled( $feature ): bool
    {
        return false; // by default
    }

    /**
     * Fields
     *
     * @param  object/null
     * @return array of field
     */
    public function getForm( $entry = null )
    {
        return [
            'main' => [
                'label' => __( 'Name' ),
                'name' => 'name',
                'value' => $entry->name ?? '',
                'description' => __( 'Provide a name to the resource.' ),
                'validation' => 'required',
            ],
            'tabs' => [
                'general' => [
                    'label' => __( 'General' ),
                    'fields' => [
                        [
                            'type' => 'text',
                            'label' => __( 'Slug' ),
                            'name' => 'slug',
                            'description' => __( 'Provide a slug to the option.' ),
                            'value' => $entry->slug ?? '',
                            'validation' => 'required',
                        ],
                        [
                            'type' => 'text',
                            'label' => __( 'Label' ),
                            'name' => 'label',
                            'description' => __( 'Provide a label to the option.' ),
                            'value' => $entry->label ?? '',
                            'validation' => 'required',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Filter POST input fields
     *
     * @param  array of fields
     * @return array of fields
     */
    public function filterPostInputs( $inputs )
    {
        return $inputs;
    }

    /**
     * Filter PUT input fields
     *
     * @param  array of fields
     * @return array of fields
     */
    public function filterPutInputs( $inputs, ProductOption $entry )
    {
        return $inputs;
    }

    /**
     * Before saving a record
     *
     * @param  Request $request
     * @return void
     */
    public function beforePost( $request )
    {
        $this->allowedTo( 'create' );

        return $request;
    }

    /**
     * After saving a record
     *
     * @param  Request $request
     * @return void
     */
    public function afterPost( $request, ProductOption $entry )
    {
        // Do something after creating a record

        return $request;
    }

    /**
     * get
     *
     * @param  string
     * @return mixed
     */
    public function get( $param )
    {
        switch ( $param ) {
            case 'model': return $this->model;
                break;
        }
    }

    /**
     * Before updating a record
     *
     * @param Request $request
     * @param  object entry
     * @return void
     */
    public function beforePut( $request, $entry )
    {
        $this->allowedTo( 'delete' );

        return $request;
    }

    /**
     * After updating a record
     *
     * @param Request $request
     * @param  object entry
     * @return void
     */
    public function afterPut( $request, ProductOption $entry )
    {
        /**
         * If the category is not visible on the POS
         * This products aren't available either.
         */
        // if ( ! (bool) $entry->displays_on_pos ) {
        //     Product::where( 'category_id', $entry->id )->update( [
        //         'status' => 'unavailable',
        //     ] );
        // } else {
        //     Product::where( 'category_id', $entry->id )->update( [
        //         'status' => 'available',
        //     ] );
        // }

        return $request;
    }

    /**
     * Before Delete
     *
     * @return void
     */
    public function beforeDelete( $namespace, $id, $model )
    {
        if ( $namespace == 'ns.products-options' ) {
            $this->allowedTo( 'delete' );
        }
    }

    /**
     * Define Columns
     */
    public function getColumns(): array
    {
        return [
            'slug' => [
                'label' => __( 'Slug' ),
                '$direction' => '',
                '$sort' => true,
            ],
            'name' => [
                'label' => __( 'Name' ),
                '$direction' => '',
                '$sort' => true,
            ],
            'label' => [
                'label' => __( 'Label' ),
                '$direction' => '',
                '$sort' => true,
            ],
            'created_at' => [
                'label' => __( 'Created At' ),
                '$direction' => '',
                '$sort' => true,
            ],
        ];
    }

    /**
     * Define actions
     */
    public function setActions( CrudEntry $entry ): CrudEntry
    {
        $entry->action(
            identifier: 'ns.products-option-values-manage',
            label: '<i class="mr-2 las la-cogs"></i> ' . __( 'Manage Values' ),
            type: 'POPUP',
            url: ns()->url( '/dashboard/' . 'products/options' . '/manage/' . $entry->id )
        );

        $entry->action(
            identifier: 'edit',
            label: __( 'Edit' ),
            type: 'GOTO',
            url: ns()->url( '/dashboard/' . 'products/options' . '/edit/' . $entry->id ),
        );

        $entry->action(
            identifier: 'delete',
            label: __( 'Delete' ),
            type: 'DELETE',
            url: ns()->url( '/api/crud/ns.products-options/' . $entry->id ),
            confirm: [
                'message' => __( 'Would you like to delete this ?' ),
            ],
        );

        return $entry;
    }

    /**
     * Bulk Delete Action
     *
     * @param    object Request with object
     * @return  false/array
     */
    public function bulkAction( Request $request )
    {
        /**
         * Deleting licence is only allowed for admin
         * and supervisor.
         */
        $user = app()->make( UsersService::class );

        if ( ! $user->is( [ 'admin', 'supervisor' ] ) ) {
            return response()->json( [
                'status' => 'error',
                'message' => __( 'You\'re not allowed to do this operation' ),
            ], 403 );
        }

        if ( $request->input( 'action' ) == 'delete_selected' ) {
            $status = [
                'success' => 0,
                'error' => 0,
            ];

            foreach ( $request->input( 'entries' ) as $id ) {
                $entity = $this->model::find( $id );
                if ( $entity instanceof ProductOption ) {
                    $entity->delete();
                    $status[ 'success' ]++;
                } else {
                    $status[ 'error' ]++;
                }
            }

            return $status;
        }

        return Hook::filter( $this->namespace . '-catch-action', false, $request );
    }

    /**
     * get Links
     *
     * @return array of links
     */
    public function getLinks(): array
    {
        return [
            'list' => ns()->url( 'dashboard/' . 'products/options' ),
            'create' => ns()->url( 'dashboard/' . 'products/options/create' ),
            'edit' => ns()->url( 'dashboard/' . 'products/options/edit/' ),
            'post' => ns()->url( 'api/crud/' . 'ns.products-options' ),
            'put' => ns()->url( 'api/crud/' . 'ns.products-options/{id}' . '' ),
        ];
    }

    /**
     * Get Bulk actions
     *
     * @return array of actions
     **/
    public function getBulkActions(): array
    {
        return Hook::filter( $this->namespace . '-bulk', [
            [
                'label' => __( 'Delete Selected Groups' ),
                'identifier' => 'delete_selected',
                'url' => ns()->route( 'ns.api.crud-bulk-actions', [
                    'namespace' => $this->namespace,
                ] ),
            ],
        ] );
    }

    /**
     * get exports
     *
     * @return array of export formats
     **/
    public function getExports()
    {
        return [];
    }
}
