<?php

namespace App\Models;

use CodeIgniter\Model;

class VisimisiModel extends Model
{
    protected $table = 'visimisi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['visi', 'misi'];
}
