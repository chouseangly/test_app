<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductOption extends NsModel
{
    use SoftDeletes;

    protected $table = 'product_options';

    /**
     * Define the relationship with product option values
     */
    public function optionValues(): HasMany
    {
        return $this->hasMany( ProductOptionValue::class, 'product_option_id' );
    }
}
