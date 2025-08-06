<?php
/**
 * Pages Controller
 * Handles page-related requests
 */
class Pages extends Controller {
    /**
     * Default method - shows the home page
     */
    public function index() {
        $data = [
            'title' => 'Welcome to Our MVC Framework',
            'description' => 'A simple PHP MVC framework'
        ];
        $this->view('pages/index', $data);
    }

    /**
     * About page
     */
    public function about() {
        $data = [
            'title' => 'About Us',
            'description' => 'Learn more about our application'
        ];
        $this->view('pages/about', $data);
    }

    /**
     * Show user profile
     * @param int $id User ID
     */
    public function profile($id) {
        // Load the User model
        $user = $this->model('User');
        
        // Get user data
        $userData = $user::find($id);
        
        if (!$userData) {
            // User not found - redirect to home with error
            $_SESSION['error'] = 'User not found';
            header('Location: /');
            exit();
        }
        
        $data = [
            'title' => 'User Profile: ' . $userData['name'],
            'user' => $userData
        ];
        
        $this->view('pages/profile', $data);
    }
}
