<?php
/**
 * Simple User Model
 * Demonstrates basic model functionality
 */
class User {
    /**
     * @var array Mock user data
     */
    private static $users = [
        1 => [
            'id' => 1,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ],
        2 => [
            'id' => 2,
            'name' => 'Jane Smith',
            'email' => 'jane@example.com'
        ]
    ];

    /**
     * Find a user by ID
     * @param int $id
     * @return array|null
     */
    public static function find($id) {
        return self::$users[$id] ?? null;
    }

    /**
     * Get all users
     * @return array
     */
    public static function all() {
        return array_values(self::$users);
    }

    /**
     * Get a user by email (example of a custom query)
     * @param string $email
     * @return array|null
     */
    public static function findByEmail($email) {
        foreach (self::$users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
}
