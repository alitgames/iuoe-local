<?php
declare(strict_types=1);
final class Authentication
{
    public static function verify(): bool
    {
        $session = new Session();
        // check if logging out first
        if (isset($_POST['submit']) && $_POST['submit'] === 'Logout') {
            $session->logOut();
            return false;
        }

        // verify session
        if ($session->verifySession()) {
            return true;
        }

        //verify user and init session
        $user = new User();
        if (
            isset($_POST['login']) && isset($_POST['password']) &&
            ($userId = $user->verifyUser($_POST['login'], $_POST['password'])) !== false
        ) {

            $session->initSession($userId);

            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }

        return false;
    }

}