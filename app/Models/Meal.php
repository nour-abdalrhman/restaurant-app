<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\support\facades\stronge;
use App\Models\Meals;
use App\Models\category;

class Meal extends Model
{
    protected $fillable = ['name' , 'description' , 'image' , 'price' , 'category_id'];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    
}
