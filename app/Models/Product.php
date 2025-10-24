<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\BelongsToRelationship;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $filable = [
        'category_id','name','image','description','news','price'
    ];
    //Liaison Belong to pour lire le contenu de la category
    
     
    
        /**
         * Get the user that owns the Product
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function category(): BelongsTo
        {
            return $this->belongsTo(Category::class);
        }
}



    
