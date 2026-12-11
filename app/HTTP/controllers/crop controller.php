<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = ['crop_name', 'farmer_name', 'quantity', 'price', 'market', 'status'];
}
