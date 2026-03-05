<?php
require_once APP_ROOT . '/app/core/Controller.php';
require_once APP_ROOT . '/app/models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            $this->redirect(isAdmin() ? 'admin/dashboard' : 'user/dashboard');
        }

        if ($this->isPost()) {
            $this->verifyCsrf();

            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $this->flash('error', 'Please enter email and password.');
                $this->redirect('auth/login');
            }

            $user = $this->userModel->authenticate($email, $password);

            if (!$user) {
                $this->flash('error', 'Invalid credentials. Please try again.');
                $this->redirect('auth/login');
            }

            // Set session
            session_regenerate_id(true);
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['role_id']       = $user['role_id'];
            $_SESSION['user_name']     = $user['name'];
            $_SESSION['user_email']    = $user['email'];
            $_SESSION['last_activity'] = time();

            $this->flash('success', 'Welcome back, ' . $user['name'] . '!');
            $this->redirect($user['role_id'] == 1 ? 'admin/dashboard' : 'user/dashboard');
        }

        $this->view('auth/login', [
            'title'        => 'Login',
            'csrf'         => $this->csrf(),
            'errorMsg'     => $this->getFlash('error'),
            'successMsg'   => $this->getFlash('success'),
        ]);
    }

    public function register(): void
    {
        if (isLoggedIn()) {
            $this->redirect(isAdmin() ? 'admin/dashboard' : 'user/dashboard');
        }

        if ($this->isPost()) {
            $this->verifyCsrf();

            $data = [
                'name'        => trim($_POST['name'] ?? ''),
                'email'       => trim($_POST['email'] ?? ''),
                'phone'       => trim($_POST['phone'] ?? ''),
                'password'    => $_POST['password'] ?? '',
                'confirm_pwd' => $_POST['confirm_password'] ?? '',
                'age'         => (int) ($_POST['age'] ?? 0),
                'skill_level' => $_POST['skill_level'] ?? '',
            ];

            // Validation
            $errors = [];
            if (strlen($data['name']) < 2) $errors[] = 'Name must be at least 2 characters.';
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
            if (!preg_match('/^[6-9]\d{9}$/', $data['phone'])) $errors[] = 'Invalid Indian phone number (10 digits starting with 6-9).';
            if (strlen($data['password']) < 8) $errors[] = 'Password must be at least 8 characters.';
            if ($data['password'] !== $data['confirm_pwd']) $errors[] = 'Passwords do not match.';
            if ($data['age'] < 5 || $data['age'] > 100) $errors[] = 'Age must be between 5 and 100.';
            if (!in_array($data['skill_level'], ['Beginner', 'Intermediate', 'Advanced'])) $errors[] = 'Invalid skill level.';

            if (empty($errors)) {
                if ($this->userModel->findByEmail($data['email'])) {
                    $errors[] = 'Email already registered. Please login.';
                }
            }

            if (!empty($errors)) {
                $this->flash('error', implode('<br>', $errors));
                $this->redirect('auth/register');
            }

            $this->userModel->createUser([
                'name'        => $data['name'],
                'email'       => $data['email'],
                'phone'       => $data['phone'],
                'password'    => $data['password'],
                'age'         => $data['age'],
                'skill_level' => $data['skill_level'],
                'role_id'     => 2,
            ]);

            $this->flash('success', 'Registration successful! Please login.');
            $this->redirect('auth/login');
        }

        $this->view('auth/register', [
            'title'      => 'Register',
            'csrf'       => $this->csrf(),
            'errorMsg'   => $this->getFlash('error'),
            'successMsg' => $this->getFlash('success'),
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect('auth/login');
    }

    public function forgotPassword(): void
    {
        if ($this->isPost()) {
            $this->verifyCsrf();
            $email = trim($_POST['email'] ?? '');

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->flash('error', 'Please enter a valid email address.');
                $this->redirect('auth/forgot-password');
            }

            $token = $this->userModel->setResetToken($email);

            // Always show success (don't reveal if email exists)
            if ($token && defined('APP_ENV') && APP_ENV === 'development') {
                $resetLink = base_url('auth/reset-password?token=' . $token);
                $this->flash('success', 'Dev mode: Reset link: <a href="' . $resetLink . '">' . $resetLink . '</a>');
            } else {
                $this->flash('success', 'If the email exists, a reset link has been sent.');
            }
            $this->redirect('auth/forgot-password');
        }

        $this->view('auth/forgot_password', [
            'title'      => 'Forgot Password',
            'csrf'       => $this->csrf(),
            'errorMsg'   => $this->getFlash('error'),
            'successMsg' => $this->getFlash('success'),
        ]);
    }

    public function resetPassword(): void
    {
        $token = trim($_GET['token'] ?? '');
        $user  = $token ? $this->userModel->validateResetToken($token) : null;

        if (!$user) {
            $this->flash('error', 'Invalid or expired reset link.');
            $this->redirect('auth/forgot-password');
        }

        if ($this->isPost()) {
            $this->verifyCsrf();
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            if (strlen($password) < 8) {
                $this->flash('error', 'Password must be at least 8 characters.');
                $this->redirect('auth/reset-password?token=' . $token);
            }
            if ($password !== $confirm) {
                $this->flash('error', 'Passwords do not match.');
                $this->redirect('auth/reset-password?token=' . $token);
            }

            $this->userModel->resetPassword($user['id'], $password);
            $this->flash('success', 'Password reset successfully! Please login.');
            $this->redirect('auth/login');
        }

        $this->view('auth/reset_password', [
            'title'    => 'Reset Password',
            'csrf'     => $this->csrf(),
            'token'    => $token,
            'errorMsg' => $this->getFlash('error'),
        ]);
    }
}
