<?php

declare(strict_types=1);

class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('dashboard');
        }

        $email = '';
        $errors = [];

        if ($this->isPost()) {
            $this->validateCsrf();
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            try {
                $user = (new User())->authenticate($email, $password);

                session_regenerate_id(true);
                $_SESSION['user'] = $user->toSession();
                $this->flash('success', 'Welcome back, ' . $user->getName() . '.');
                $this->redirect('dashboard');
            } catch (ValidationException $exception) {
                $errors = $exception->getErrors();
            }
        }

        $this->view('login_view', [
            'title' => 'Sign In',
            'errors' => $errors,
            'email' => $email,
        ], 'auth');
    }

    public function logout(): void
    {
        $this->requirePost();
        $this->validateCsrf();

        unset($_SESSION['user'], $_SESSION['csrf_token']);
        session_regenerate_id(true);
        $this->flash('success', 'You have been signed out successfully.');
        $this->redirect('login');
    }
}
