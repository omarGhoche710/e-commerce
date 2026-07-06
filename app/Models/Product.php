<?php

namespace App\Models;

use File;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'category_id', 'new_price'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function new_price()
    {
        return "$" . (int) $this->new_price;
    }

    public function old_price()
    {
        if (!$this->old_price) {
            return "";
        }
        return "$" . (int) $this->old_price;
    }

    public function checkImage()
    {
        if ($this->image && File::exists(public_path('products/' . $this->image))) {
            return "<img src='" . asset('products/' . $this->image) . "' alt='Product Image'>";
        } else {
            return "<span class='text-muted'>No Image</span>";
        }
    }

}
