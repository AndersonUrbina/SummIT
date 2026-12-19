<?php
// userModel.php

// Class to handle user related operations/queries
class userModel {

    // Define connector
    private $dbconnect;

    public function __construct($dbconnect){
        $this->dbconnect = $dbconnect;
    }

    // Fetch all users
    public function getAllUsers() {
        $query = pg_query($this->dbconnect, 'SELECT * FROM users');
        return pg_fetch_all($query);
    }

    // Fetch all users with job title names, department names, and all details
    public function getAllUsersWithDetails() {
        $query = pg_query($this->dbconnect,
            'SELECT u.*,
                CONCAT(u.first_name, \' \', u.last_name) AS user_name, 
                jt.title_name AS job_title_name, d.department_name AS department_name
                FROM users u
                LEFT JOIN job_title jt ON u.job_title_id = jt.title_id
                LEFT JOIN departments d ON jt.department_id = d.department_id');
        return pg_fetch_all($query);
    }

    //Authenticate users by username and password
    public function authenticate($username) {
        $query = pg_query_params($this->dbconnect,
            'SELECT * FROM users WHERE username = $1', [$username]);
        return pg_fetch_assoc($query);
    }   

    // Create user
    public function createUser($firstName, $lastName, $username, $password, $email, $role, $job_title_id) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $query = pg_query_params($this->dbconnect,
            'INSERT INTO users (first_name, last_name, username, password_hash, email, role, job_title_id)
            VALUES ($1, $2, $3, $4, $5, $6, $7)',
            [$firstName, $lastName, $username, $hashed, $email, $role, $job_title_id]);

        return $query !== false;
    }   

    // Fetch user by id
    public function getUserById($user_id){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM users WHERE user_id = $1', array($user_id));
        return pg_fetch_all($query);
    }
}