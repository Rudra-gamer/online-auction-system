<?php
/**
 * Notification Class
 * Handles user and admin notifications
 */

class Notification {
    
    /**
     * Create a new notification
     * @param string $username
     * @param string $message
     * @param string $type
     * @return bool
     */
    public static function create($username, $message, $type = 'System') {
        try {
            $sql = "INSERT INTO Notification (UserName, Message, NotificationType, Seen) 
                    VALUES (:username, :message, :type, 'No')";
            executeQuery($sql, [
                ':username' => $username,
                ':message' => $message,
                ':type' => $type
            ]);
            return true;
        } catch (Exception $e) {
            error_log("Create Notification Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get user notifications
     * @param string $username
     * @param bool $unreadOnly
     * @return array
     */
    public static function getUserNotifications($username, $unreadOnly = false) {
        if ($unreadOnly) {
            $sql = "SELECT * FROM Notification 
                    WHERE UserName = :username AND Seen = 'No' 
                    ORDER BY CreatedDate DESC";
        } else {
            $sql = "SELECT * FROM Notification 
                    WHERE UserName = :username 
                    ORDER BY CreatedDate DESC 
                    LIMIT 50";
        }
        return fetchAll($sql, [':username' => $username]);
    }
    
    /**
     * Get unread notification count
     * @param string $username
     * @return int
     */
    public static function getUnreadCount($username) {
        $sql = "SELECT COUNT(*) as count FROM Notification 
                WHERE UserName = :username AND Seen = 'No'";
        $result = fetchOne($sql, [':username' => $username]);
        return (int)$result['count'];
    }
    
    /**
     * Mark notification as read
     * @param int $notificationId
     * @return bool
     */
    public static function markAsRead($notificationId) {
        try {
            $sql = "UPDATE Notification SET Seen = 'Yes' WHERE NotificationID = :id";
            executeQuery($sql, [':id' => $notificationId]);
            return true;
        } catch (Exception $e) {
            error_log("Mark As Read Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Mark all user notifications as read
     * @param string $username
     * @return bool
     */
    public static function markAllAsRead($username) {
        try {
            $sql = "UPDATE Notification SET Seen = 'Yes' WHERE UserName = :username";
            executeQuery($sql, [':username' => $username]);
            return true;
        } catch (Exception $e) {
            error_log("Mark All As Read Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete notification
     * @param int $notificationId
     * @param string $username (for authorization)
     * @return bool
     */
    public static function delete($notificationId, $username) {
        try {
            $sql = "DELETE FROM Notification 
                    WHERE NotificationID = :id AND UserName = :username";
            executeQuery($sql, [':id' => $notificationId, ':username' => $username]);
            return true;
        } catch (Exception $e) {
            error_log("Delete Notification Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete all user notifications
     * @param string $username
     * @return bool
     */
    public static function deleteAll($username) {
        try {
            $sql = "DELETE FROM Notification WHERE UserName = :username";
            executeQuery($sql, [':username' => $username]);
            return true;
        } catch (Exception $e) {
            error_log("Delete All Notifications Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create admin notification
     * @param string $name
     * @param string $message
     * @param string $email
     * @param string $phone
     * @return bool
     */
    public static function createAdminNotification($name, $message, $email = null, $phone = null) {
        try {
            $sql = "INSERT INTO ANotification (Name, Message, Email, Phone, Status) 
                    VALUES (:name, :message, :email, :phone, 'Pending')";
            executeQuery($sql, [
                ':name' => $name,
                ':message' => $message,
                ':email' => $email,
                ':phone' => $phone
            ]);
            return true;
        } catch (Exception $e) {
            error_log("Create Admin Notification Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get admin notifications
     * @return array
     */
    public static function getAdminNotifications() {
        $sql = "SELECT * FROM ANotification ORDER BY CreatedDate DESC LIMIT 100";
        return fetchAll($sql);
    }
    
    /**
     * Reply to admin notification
     * @param int $notificationId
     * @param string $reply
     * @return bool
     */
    public static function replyToAdminNotification($notificationId, $reply) {
        try {
            // Get notification details
            $sql = "SELECT * FROM ANotification WHERE ANotificationID = :id";
            $notification = fetchOne($sql, [':id' => $notificationId]);
            
            if (!$notification) {
                return false;
            }
            
            // Update status
            $updateSql = "UPDATE ANotification SET Status = 'Reviewed' WHERE ANotificationID = :id";
            executeQuery($updateSql, [':id' => $notificationId]);
            
            // In a real application, you would send email here
            // For now, we'll just log it
            error_log("Admin Reply to {$notification['Name']}: $reply");
            
            return true;
        } catch (Exception $e) {
            error_log("Reply To Admin Notification Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete admin notification
     * @param int $notificationId
     * @return bool
     */
    public static function deleteAdminNotification($notificationId) {
        try {
            $sql = "DELETE FROM ANotification WHERE ANotificationID = :id";
            executeQuery($sql, [':id' => $notificationId]);
            return true;
        } catch (Exception $e) {
            error_log("Delete Admin Notification Error: " . $e->getMessage());
            return false;
        }
    }
}
