<?php
/**
 * User Class
 * Handles all user-related database operations
 */

class User {
    
    /**
     * Register new user
     * @param array $data User data
     * @return bool|int User ID on success, false on failure
     */
    public static function register($data) {
        try {
            // Check if username already exists
            if (self::usernameExists($data['username'])) {
                throw new Exception("Username already exists");
            }
            
            // Check if email already exists
            if (self::emailExists($data['email'])) {
                throw new Exception("Email already exists");
            }
            
            // Hash password
            $hashedPassword = hashPassword($data['password']);
            
            $sql = "INSERT INTO User (Name, UserName, Password, Email, Phone, Gender, DOB, Address, Photo, Status) 
                    VALUES (:name, :username, :password, :email, :phone, :gender, :dob, :address, :photo, 'Active')";
            
            $params = [
                ':name' => $data['name'],
                ':username' => $data['username'],
                ':password' => $hashedPassword,
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':gender' => $data['gender'],
                ':dob' => $data['dob'],
                ':address' => $data['address'],
                ':photo' => $data['photo'] ?? 'uploads/users/default.jpg'
            ];
            
            executeQuery($sql, $params);
            return lastInsertId();
            
        } catch (Exception $e) {
            error_log("Registration Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Login user
     * @param string $username
     * @param string $password
     * @return array|false User data or false
     */
    public static function login($username, $password) {
        try {
            $sql = "SELECT * FROM User WHERE UserName = :username AND Status = 'Active' LIMIT 1";
            $user = fetchOne($sql, [':username' => $username]);
            
            if ($user && verifyPassword($password, $user['Password'])) {
                // Update last login
                self::updateLastLogin($username);
                
                // Set session variables
                safeSessionRegenerateId();
                $_SESSION['user_logged_in'] = true;
                $_SESSION['username'] = $user['UserName'];
                $_SESSION['name'] = $user['Name'];
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['last_activity'] = time();
                
                return $user;
            }
            
            return false;
            
        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user by username
     * @param string $username
     * @return array|false
     */
    public static function getByUsername($username) {
        $sql = "SELECT * FROM User WHERE UserName = :username LIMIT 1";
        return fetchOne($sql, [':username' => $username]);
    }
    
    /**
     * Get user by email
     * @param string $email
     * @return array|false
     */
    public static function getByEmail($email) {
        $sql = "SELECT * FROM User WHERE Email = :email LIMIT 1";
        return fetchOne($sql, [':email' => $email]);
    }
    
    /**
     * Check if username exists
     * @param string $username
     * @return bool
     */
    public static function usernameExists($username) {
        $sql = "SELECT COUNT(*) as count FROM User WHERE UserName = :username";
        $result = fetchOne($sql, [':username' => $username]);
        return $result['count'] > 0;
    }
    
    /**
     * Check if email exists
     * @param string $email
     * @return bool
     */
    public static function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM User WHERE Email = :email";
        $result = fetchOne($sql, [':email' => $email]);
        return $result['count'] > 0;
    }
    
    /**
     * Update user profile
     * @param string $username
     * @param array $data
     * @return bool
     */
    public static function updateProfile($username, $data) {
        try {
            $existing = fetchOne(
                "SELECT UserID FROM User WHERE Email = :email AND UserName != :username LIMIT 1",
                [
                    ':email' => $data['email'],
                    ':username' => $username
                ]
            );

            if ($existing) {
                throw new Exception("Email already registered by another user");
            }

            $sql = "UPDATE User 
                    SET Name = :name, Email = :email, Phone = :phone, 
                        Address = :address, Photo = :photo 
                    WHERE UserName = :username";
            
            $params = [
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':address' => $data['address'],
                ':photo' => $data['photo'],
                ':username' => $username
            ];
            
            executeQuery($sql, $params);
            return true;
            
        } catch (Exception $e) {
            error_log("Update Profile Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Change password
     * @param string $username
     * @param string $oldPassword
     * @param string $newPassword
     * @return bool
     */
    public static function changePassword($username, $oldPassword, $newPassword) {
        try {
            // Verify old password
            $user = self::getByUsername($username);
            if (!$user || !verifyPassword($oldPassword, $user['Password'])) {
                return false;
            }
            
            // Update with new password
            $hashedPassword = hashPassword($newPassword);
            $sql = "UPDATE User SET Password = :password WHERE UserName = :username";
            executeQuery($sql, [':password' => $hashedPassword, ':username' => $username]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("Change Password Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Reset password (forgot password)
     * @param string $email
     * @param string $newPassword
     * @return bool
     */
    public static function resetPassword($email, $newPassword) {
        try {
            $hashedPassword = hashPassword($newPassword);
            $sql = "UPDATE User SET Password = :password WHERE Email = :email";
            executeQuery($sql, [':password' => $hashedPassword, ':email' => $email]);
            return true;
        } catch (Exception $e) {
            error_log("Reset Password Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all users (admin)
     * @return array
     */
    public static function getAllUsers() {
        $sql = "SELECT UserID, Name, UserName, Email, Phone, Gender, DOB, 
                       Address, Photo, RegistrationDate, Status 
                FROM User 
                WHERE Status != 'Deleted'
                ORDER BY RegistrationDate DESC";
        return fetchAll($sql);
    }
    
    /**
     * Delete user (admin)
     * @param int $userId
     * @return bool
     */
    public static function deleteUser($userId) {
        try {
            $sql = "UPDATE User SET Status = 'Deleted' WHERE UserID = :user_id";
            executeQuery($sql, [':user_id' => $userId]);
            return true;
        } catch (Exception $e) {
            error_log("Delete User Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login timestamp
     * @param string $username
     */
    private static function updateLastLogin($username) {
        $sql = "UPDATE User SET LastLogin = NOW() WHERE UserName = :username";
        executeQuery($sql, [':username' => $username]);
    }
    
    /**
     * Get user statistics
     * @param string $username
     * @return array
     */
    public static function getUserStats($username) {
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM Product WHERE UserName = :username1) as total_posts,
                    (SELECT COUNT(*) FROM Product WHERE UserName = :username2 AND ProductStatus = 'Yes') as sold_items,
                    (SELECT COUNT(*) FROM Product WHERE Buyer = :username3 AND ProductStatus = 'No') as active_bids,
                    (SELECT COUNT(*) FROM Product WHERE Buyer = :username4 AND ProductStatus = 'Yes') as won_bids";
        
        return fetchOne($sql, [
            ':username1' => $username,
            ':username2' => $username,
            ':username3' => $username,
            ':username4' => $username
        ]);
    }
}
