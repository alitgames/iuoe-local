<?php
declare(strict_types=1);
final class Authentication
{
    public static function authenticate(): string|false
    {
        $session = new Session();
        // check if logging out first
        if (isset($_POST['submit']) && $_POST['submit'] === 'Logout') {
            $session->logOut();
            return 'logged_out';
        }

        // verify session
        if ($session->verifySession()) {
            return 'verified';
        }

        //verify user and init session
        $user = new User();
        if (
            isset($_POST['login']) && isset($_POST['password']) &&
            ($userId = $user->verifyUser($_POST['login'], $_POST['password'])) !== false
        ) {

            $session->initSession($userId);
            return 'logged_in';
        }

        return false;
    }

}