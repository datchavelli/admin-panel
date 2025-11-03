<?php 
// File: src/Models/BaseModel.php
// File: src/Models/BaseModel.php
namespace AdminPanel\Models;

use AdminPanel\Core\Database;

class BaseModel
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}

