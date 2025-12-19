<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'price', 'description'];

    protected $useTimestamps = true; // created_at & updated_at otomatis
}
