<?php

require_once 'Database.php';

class User extends Database
{
    public function startSession()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function usernameExists($username)
    {
        $sql = "SELECT COUNT(*) as username_count 
                FROM fiverr_clone_users 
                WHERE username = ?";
        $count = $this->executeQuerySingle($sql, [$username]);
        return $count['username_count'] > 0;
    }

    public function emailExists($email)
    {
        $sql = "SELECT COUNT(*) as email_count 
                FROM fiverr_clone_users 
                WHERE email = ?";
        $count = $this->executeQuerySingle($sql, [$email]);
        return $count['email_count'] > 0;
    }

    public function registerUser($username, $email, $hashedPassword, $contact_number, $role, $display_picture)
    {
        $sql = "INSERT INTO fiverr_clone_users 
                   (username, email, password_hash, contact_number, role, display_picture, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        return $this->executeNonQuery($sql, [
            $username,
            $email,
            $hashedPassword,
            $contact_number,
            $role,
            $display_picture
        ]);
    }

    public function loginUser($email, $password)
    {
        $sql = "SELECT user_id, username, email, role, password_hash, display_picture 
                FROM fiverr_clone_users 
                WHERE email = ?";
        $user = $this->executeQuerySingle($sql, [$email]);

        if ($user && password_verify($password, $user['password_hash'])) {
            $this->startSession();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['display_picture'] = $user['display_picture'];
            return true;
        }
        return false;
    }

    public function isLoggedIn()
    {
        $this->startSession();
        return isset($_SESSION['user_id']);
    }

    public function isAdmin()
    {
        $this->startSession();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'fiverr_administrator';
    }

    public function logout()
    {
        $this->startSession();
        session_unset();
        session_destroy();
    }

    public function getUsers($id = null)
    {
        if ($id) {
            $sql = "SELECT * FROM fiverr_clone_users WHERE user_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM fiverr_clone_users";
        return $this->executeQuery($sql);
    }


    public function updateProfile($userId, $fullName, $username, $email, $contactNumber, $password = null)
    {
        try {
            if ($password) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE fiverr_clone_users 
                    SET username = ?, email = ?, contact_number = ?, password_hash = ?
                    WHERE user_id = ?";
                $this->executeNonQuery($sql, [$username, $email, $contactNumber, $hashed, $userId]);
            } else {
                $sql = "UPDATE fiverr_clone_users 
                    SET username = ?, email = ?, contact_number = ?
                    WHERE user_id = ?";
                $this->executeNonQuery($sql, [$username, $email, $contactNumber, $userId]);
            }
            return ['success' => true, 'message' => 'Profile updated successfully.'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error updating profile: ' . $e->getMessage()];
        }
    }


    public function deleteUser($id)
    {
        $sql = "DELETE FROM fiverr_clone_users WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
}

?>