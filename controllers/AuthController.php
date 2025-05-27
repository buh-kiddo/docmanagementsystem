<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Role.php';
require_once __DIR__ . '/../includes/Auth.php';

/**
 * Authentication Controller
 * Handles user authentication and registration
 */
class AuthController extends Controller {
    private $userModel;
    private $roleModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->userModel = new User();
        $this->roleModel = new Role();
    }
    
    /**
     * Show login form
     */
    public function showLoginForm() {
        // Redirect to dashboard if already logged in
        if (Auth::isLoggedIn()) {
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        return $this->render('auth/login', [
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Process login
     */
    public function login() {
        // Validate form data
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $errors = $this->validate(
            ['username' => $username, 'password' => $password],
            ['username' => 'required', 'password' => 'required']
        );
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please fill in all required fields');
            $this->redirect('/Document_Management_System/login.php');
        }
        
        // Attempt to authenticate
        $user = $this->userModel->authenticate($username, $password);
        
        if ($user) {
            Auth::login($user);
            $this->setFlash('success', 'Welcome back, ' . $user['username'] . '!');
            $this->redirect('/Document_Management_System/dashboard.php');
        } else {
            $this->setFlash('error', 'Invalid username or password');
            $this->redirect('/Document_Management_System/login.php');
        }
    }
    
    /**
     * Process logout
     */
    public function logout() {
        Auth::logout();
        $this->setFlash('success', 'You have been logged out successfully');
        $this->redirect('/Document_Management_System/login.php');
    }
    
    /**
     * Show registration form
     */
    public function showRegisterForm() {
        // Redirect to dashboard if already logged in
        if (Auth::isLoggedIn()) {
            $this->redirect('/Document_Management_System/dashboard.php');
        }
        
        // Get all roles for the form
        $roles = $this->roleModel->getAllRoles();
        
        return $this->render('auth/register', [
            'roles' => $roles,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Process registration
     */
    public function register() {
        // Validate form data
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $email = $_POST['email'] ?? '';
        $firstName = $_POST['first_name'] ?? '';
        $lastName = $_POST['last_name'] ?? '';
        $companyId = $_POST['company_id'] ?? null;
        
        $errors = $this->validate([
            'username' => $username,
            'password' => $password,
            'confirm_password' => $confirmPassword,
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName
        ], [
            'username' => 'required|min:3|max:50',
            'password' => 'required|min:6',
            'confirm_password' => 'required',
            'email' => 'required|email',
            'first_name' => 'required',
            'last_name' => 'required'
        ]);
        
        // Check if passwords match
        if ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/Document_Management_System/register.php');
        }
        
        // Create user
        $userData = [
            'username' => $username,
            'password' => $password, // Will be hashed in the model
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'company_id' => $companyId,
            'status' => 'active'
        ];
        
        $userId = $this->userModel->createUser($userData);
        
        if ($userId) {
            // Assign default role (user)
            $userRole = $this->roleModel->getRoleByName('user');
            if ($userRole) {
                $this->userModel->assignRole($userId, $userRole['id']);
            }
            
            $this->setFlash('success', 'Registration successful! You can now log in.');
            $this->redirect('/Document_Management_System/login.php');
        } else {
            $this->setFlash('error', 'Failed to create account. Please try again.');
            $this->redirect('/Document_Management_System/register.php');
        }
    }
    
    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm() {
        return $this->render('auth/forgot_password', [
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Process forgot password request
     */
    public function forgotPassword() {
        $email = $_POST['email'] ?? '';
        
        $errors = $this->validate(['email' => $email], ['email' => 'required|email']);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please enter a valid email address');
            $this->redirect('/Document_Management_System/forgot_password.php');
        }
        
        // In a real application, you would:
        // 1. Generate a reset token
        // 2. Store it in the database with an expiration time
        // 3. Send an email with a reset link
        
        // For this example, we'll just show a success message
        $this->setFlash('success', 'If an account with that email exists, you will receive password reset instructions.');
        $this->redirect('/Document_Management_System/login.php');
    }
}
