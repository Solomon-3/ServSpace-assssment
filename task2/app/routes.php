<?php
/**
 * Application Routes
 * Define your application routes here
 */

// Home page
$router->get('/', 'Pages@index');

// About page
$router->get('/about', 'Pages@about');

// User profile with dynamic parameter
$router->get('/profile/{id}', 'Pages@profile');

// Example of a POST route (for form submissions)
// $router->post('/submit', 'FormController@submit');
