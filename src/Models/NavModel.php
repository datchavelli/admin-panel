<?php

// File: src/Models/UserModel.php
namespace AdminPanel\Models;
use PDO;

class NavModel extends BaseModel
{
    protected $db;

    public function getNavRoutes($user_role_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM admin_panel WHERE FIND_IN_SET( :role_id , required_roles) AND listing_show = 1 ORDER BY listing_order');
        $stmt->bindValue(':role_id', $user_role_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNavRouteInfo($url)
    {
        $stmt = $this->db->prepare('SELECT * FROM admin_panel WHERE url = :url');
        $stmt->bindValue(":url", $url, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getStaticNavRoutes($user_role_id)
    {
        $stmt = $this->db->prepare('SELECT * FROM web_admin_menu WHERE FIND_IN_SET( :role_id , required_roles) AND listing_show = 1 ORDER BY sort');
        $stmt->bindValue(':role_id', $user_role_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}