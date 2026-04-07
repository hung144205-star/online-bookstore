<?php

class AuthController extends Controller
{
    public function loginForm()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        // Validate input
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->setFlash('error', 'Vui lòng điền đầy đủ email và mật khẩu');
            $this->redirect('/login');
        }

        // Verify CSRF token
        $this->verifyCsrfToken();

        // Find user by email
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                $this->redirect('/admin');
            } else {
                $this->redirect('/');
            }
        } else {
            $this->setFlash('error', 'Email hoặc mật khẩu không đúng');
            $this->redirect('/login');
        }
    }

    public function registerForm()
    {
        $this->view('auth/register');
    }

    public function register()
    {
        // Get input data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate input
        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            $this->setFlash('error', 'Vui lòng điền đầy đủ thông tin');
            $this->redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Email không hợp lệ');
            $this->redirect('/register');
        }

        if (strlen($password) < 8) {
            $this->setFlash('error', 'Mật khẩu phải có ít nhất 8 ký tự');
            $this->redirect('/register');
        }

        if ($password !== $confirmPassword) {
            $this->setFlash('error', 'Mật khẩu xác nhận không khớp');
            $this->redirect('/register');
        }

        // Verify CSRF token
        $this->verifyCsrfToken();

        // Check if email already exists
        $userModel = new User();
        if ($userModel->emailExists($email)) {
            $this->setFlash('error', 'Email này đã được đăng ký');
            $this->redirect('/register');
        }

        // Hash password and create user
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $userModel->create($name, $email, $hashedPassword);

        $this->setFlash('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
        $this->redirect('/login');
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('/login');
    }

    public function forgotPasswordForm()
    {
        $this->view('auth/forgot-password');
    }

    public function forgotPassword()
    {
        $email = $_POST['email'] ?? '';

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Vui lòng nhập email hợp lệ');
            $this->redirect('/forgot-password');
        }

        $this->verifyCsrfToken();

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            $this->setFlash('error', 'Email không tồn tại trong hệ thống');
            $this->redirect('/forgot-password');
        }

        // Generate random password
        $newPassword = $this->generateRandomPassword(10);
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Update password in database
        $userModel->updatePassword($email, $hashedPassword);

        // Store new password in session to display
        $_SESSION['new_password'] = $newPassword;

        $this->redirect('/forgot-password');
    }

    private function generateRandomPassword($length = 10)
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        $charLength = strlen($chars);
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $charLength - 1)];
        }
        return $password;
    }

    public function profile()
    {
        $this->requireLogin();
        
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        
        // Get user orders
        $orderModel = new Order();
        $orders = $orderModel->getByUser($_SESSION['user_id']);
        
        $this->view('auth/profile', [
            'user' => $user,
            'orders' => $orders
        ]);
    }

    public function updateProfile()
    {
        $this->requireLogin();
        
        $name = $_POST['name'] ?? '';
        
        if (empty($name)) {
            $this->setFlash('error', 'Vui lòng nhập tên');
            $this->redirect('/profile');
        }
        
        $this->verifyCsrfToken();
        
        $userModel = new User();
        $userModel->updateName($_SESSION['user_id'], $name);
        
        // Update session
        $_SESSION['user_name'] = $name;
        
        $this->setFlash('success', 'Cập nhật thông tin thành công');
        $this->redirect('/profile');
    }

    public function changePassword()
    {
        $this->requireLogin();
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validate
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $this->setFlash('error', 'Vui lòng điền đầy đủ thông tin');
            $this->redirect('/profile');
        }
        
        if (strlen($newPassword) < 8) {
            $this->setFlash('error', 'Mật khẩu mới phải có ít nhất 8 ký tự');
            $this->redirect('/profile');
        }
        
        if ($newPassword !== $confirmPassword) {
            $this->setFlash('error', 'Mật khẩu xác nhận không khớp');
            $this->redirect('/profile');
        }
        
        $this->verifyCsrfToken();
        
        // Verify current password
        $userModel = new User();
        $user = $userModel->findById($_SESSION['user_id']);
        
        if (!password_verify($currentPassword, $user['password'])) {
            $this->setFlash('error', 'Mật khẩu hiện tại không đúng');
            $this->redirect('/profile');
        }
        
        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $userModel->updatePasswordById($_SESSION['user_id'], $hashedPassword);
        
        $this->setFlash('success', 'Đổi mật khẩu thành công');
        $this->redirect('/profile');
    }
}