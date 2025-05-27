<?php
/**
 * Base Controller Class
 * Provides common functionality for all controllers
 */
class Controller {
    /**
     * Render a view with data
     * 
     * @param string $view View name
     * @param array $data Data to pass to the view
     * @return string Rendered view
     */
    protected function render($view, $data = []) {
        // Extract data to make variables available in the view
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        require_once __DIR__ . "/../views/{$view}.php";
        
        // Get the content of the buffer
        $content = ob_get_clean();
        
        // Include the layout file
        require_once __DIR__ . '/../views/layouts/main.php';
        
        // Return the rendered view
        return ob_get_clean();
    }
    
    /**
     * Set flash message
     * 
     * @param string $type Message type (success, error, info, warning)
     * @param string|array $message Message content
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
    
    /**
     * Get flash messages
     * 
     * @return array Flash messages
     */
    protected function getFlash() {
        $flash = isset($_SESSION['flash']) ? $_SESSION['flash'] : [];
        unset($_SESSION['flash']);
        return $flash;
    }
    
    /**
     * Redirect to a URL
     * 
     * @param string $url URL to redirect to
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }
}
