<?php

namespace AdminPanel\Controllers;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use AdminPanel\Core\View;
use AdminPanel\Models\UserModel;

class AuthController extends BaseController
{

    public function login(Request $request)
    {
        if ($request->getMethod() === 'POST') {
            $username = $request->request->get('usrnm');
            $password = $request->request->get('pass');

            // Find user by username
            $user = $this->getUserModel()->findUserByUsername($username);
            $checkPassword = md5($password) == $user['password'];
            // Verify user exists and password matches
            if ($user && $checkPassword) {
                // Store user in session
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role_name'], 
                    'role_id' => $user['role_id'], 
                ];

                // Redirect to admin dashboard
                return new Response('Redirecting to admin...', 302, ['Location' => $GLOBALS['config']['base_path'] . '/home']);
            }

            $_SESSION['login_attempt_message'] = "Nije Pronadjen korisnik";
            return new Response('Invalid credentials', 302, ['Location' => $GLOBALS['config']['base_path'] . '/login']);
        }

        ob_start();
       View::renderTemplate('pages/login', [
            'title' => 'Dashboard',
        ]);
        $content = ob_get_clean();
        // Render login form
        return new Response($content);
    }

    public function logout()
    {
        session_destroy(); // Destroy the session
        return new Response('Redirecting to login...', 302, ['Location' => $GLOBALS['config']['base_path'].'/login']);
    }
}
