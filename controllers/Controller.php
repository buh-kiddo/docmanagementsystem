<?php
/**
 * Base Controller Class
 * Provides common functionality for all controllers
 */
class Controller {
    /**
     * Render a view with data
     */
    protected function render($view, $data = []) {
        // Extract data to make variables available in the view
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        include __DIR__ . "/../views/{$view}.php";
        
        // Get the content and clean the buffer
        $content = ob_get_clean();
        
        // Return the rendered content
        return $content;
    }
    
    /**
     * Redirect to a URL
     */
    protected function redirect($url) {
        // Check if URL already starts with the application path
        if (strpos($url, '/Document_Management_System/') !== 0) {
            // Add application path prefix if not already present
            $url = '/Document_Management_System' . $url;
        }
        
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Set a flash message
     */
    protected function setFlash($type, $message) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['flash'][$type] = $message;
    }
    
    /**
     * Get flash messages and clear them
     */
    protected function getFlash() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        
        return $flash;
    }
    
    /**
     * Validate form data
     */
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            // Skip if field is not required and is empty
            if (strpos($rule, 'required') === false && empty($data[$field])) {
                continue;
            }
            
            // Check required fields
            if (strpos($rule, 'required') !== false && empty($data[$field])) {
                $errors[$field] = ucfirst($field) . ' is required';
                continue;
            }
            
            // Check email format
            if (strpos($rule, 'email') !== false && !filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = ucfirst($field) . ' must be a valid email address';
            }
            
            // Check numeric values
            if (strpos($rule, 'numeric') !== false && !is_numeric($data[$field])) {
                $errors[$field] = ucfirst($field) . ' must be a number';
            }
            
            // Check minimum length
            if (preg_match('/min:(\d+)/', $rule, $matches)) {
                $min = $matches[1];
                if (strlen($data[$field]) < $min) {
                    $errors[$field] = ucfirst($field) . ' must be at least ' . $min . ' characters';
                }
            }
            
            // Check maximum length
            if (preg_match('/max:(\d+)/', $rule, $matches)) {
                $max = $matches[1];
                if (strlen($data[$field]) > $max) {
                    $errors[$field] = ucfirst($field) . ' must not exceed ' . $max . ' characters';
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Handle AJAX requests
     */
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Check if request is AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    
    /**
     * Get request method
     */
    protected function getMethod() {
        return strtolower($_SERVER['REQUEST_METHOD']);
    }
    
    /**
     * Check if request is POST
     */
    protected function isPost() {
        return $this->getMethod() === 'post';
    }
    
    /**
     * Check if request is GET
     */
    protected function isGet() {
        return $this->getMethod() === 'get';
    }
}
