<?php

namespace AdminPanel\Controllers;

use AdminPanel\Models\UserModel;

class BaseController
{
    public $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel(); // Initialize the UserModel
    }

    public function getUserModel(){
        return $this->userModel;
    }

}