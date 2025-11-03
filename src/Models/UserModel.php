<?php

// File: src/Models/UserModel.php
namespace AdminPanel\Models;
use PDO;

class UserModel extends BaseModel
{
    protected $db;


    public function getAllUsers()
    {
        $stmt = $this->db->query('SELECT * FROM admin_users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findUserById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM admin_users WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findUserByUsername($username)
    {
        $stmt = $this->db->prepare(
            'SELECT role_id, ar.name as role_name, username, email, au.position, firstname, lastname, au.password FROM admin_users au 
                    INNER JOIN admin_user_roles aur ON au.id = aur.user_id 
                    INNER JOIN admin_roles ar ON aur.role_id = ar.id
                    WHERE username = :username');
        $stmt->bindValue(":username", $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}