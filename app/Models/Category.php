<?php

namespace App\Models;

use File;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'order'];


    public function checkImage()
    {
        if ($this->image && File::exists(public_path('categories/' . $this->image))) {
            return "<a href='" . asset('categories/' . $this->image) . "'>
                        <img src='" . asset('categories/' . $this->image) . "' alt='Product Image' width='60'>
                    </a>";
        } else {
            return "<span class='text-muted'>No Image</span>";
        }

    }

    public function checkImage2()
    {
        if ($this->image && File::exists(public_path('categories/' . $this->image))) {
            return "<a href='" . route('products.by.category', ['id' => $this->id]) . "'>
                <img src='" . asset('categories/' . $this->image) . "' alt='Category Image' width='60'>
            </a>";
        } else {
            return "<span class='text-muted'>No Image</span>";
        }


    }

}
