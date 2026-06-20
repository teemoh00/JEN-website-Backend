<?php

namespace Src\Controllers;

use Src\Models\User;

class UserController {
    public function index() {
        $model = new User();
        // findAll() is inherited from BaseModel
        $users = $model->findAll();
        
        // Remove password hashes before sending
        $sanitizedUsers = array_map(function($u) {
            unset($u['password_hash']);
            return $u;
        }, $users);

        echo json_encode($sanitizedUsers);
    }
}
