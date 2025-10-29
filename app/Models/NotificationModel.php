<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'user_id',
        'message',
        'is_read',
        'created_at'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    // Validation rules
    protected $validationRules = [
        'user_id' => 'required|integer|is_natural',
        'message' => 'required|max_length[255]'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID is required',
            'integer' => 'User ID must be an integer',
            'is_natural' => 'User ID must be a positive number'
        ],
        'message' => [
            'required' => 'Message is required',
            'max_length' => 'Message cannot exceed 255 characters'
        ]
    ];

    /**
     * Get the count of unread notifications for a user
     * 
     * @param int $userId The user ID
     * @return int Count of unread notifications
     */
    public function getUnreadCount($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /**
     * Get the latest notifications for a user
     * 
     * @param int $userId The user ID
     * @param int $limit Number of notifications to retrieve (default: 5)
     * @return array Array of notifications
     */
    public function getNotificationsForUser($userId, $limit = 5)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Mark a notification as read
     * 
     * @param int $notificationId The notification ID
     * @return bool True on success, false on failure
     */
    public function markAsRead($notificationId)
    {
        return $this->update($notificationId, ['is_read' => 1]);
    }

    /**
     * Create a new notification
     * 
     * @param int $userId The user ID
     * @param string $message The notification message
     * @return int|false The inserted ID or false on failure
     */
    public function createNotification($userId, $message)
    {
        $data = [
            'user_id' => $userId,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->insert($data)) {
            return $this->getInsertID();
        }

        return false;
    }

    /**
     * Get all unread notifications for a user
     * 
     * @param int $userId The user ID
     * @return array Array of unread notifications
     */
    public function getUnreadNotifications($userId)
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Mark all notifications as read for a user
     * 
     * @param int $userId The user ID
     * @return bool True on success, false on failure
     */
    public function markAllAsRead($userId)
    {
        return $this->where('user_id', $userId)
                    ->set(['is_read' => 1])
                    ->update();
    }

    /**
     * Delete old read notifications (cleanup)
     * 
     * @param int $days Number of days to keep notifications (default: 30)
     * @return bool True on success, false on failure
     */
    public function deleteOldNotifications($days = 30)
    {
        $date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        return $this->where('is_read', 1)
                    ->where('created_at <', $date)
                    ->delete();
    }
}

