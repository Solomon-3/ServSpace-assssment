<?php
/**
 * Base Controller
 * Loads models and views
 */
class Controller {
    /**
     * Load a model
     * @param string $model
     * @return object
     */
    public function model($model) {
        // Require model file
        require_once '../app/models/' . $model . '.php';
        
        // Instantiate model
        return new $model();
    }

    /**
     * Load a view
     * @param string $view
     * @param array $data
     */
    public function view($view, $data = []) {
        // Check for view file
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            // View does not exist
            die('View does not exist');
        }
    }
}
