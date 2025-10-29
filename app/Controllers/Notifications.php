<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class Notifications extends BaseController
{
    protected $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
    }

    /**
     * Get notifications for the logged-in user (AJAX endpoint)
     * Returns JSON with unread count and list of notifications
     * 
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function get()
    {
        // Check if user is logged in
        if (!$this->session->has('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not logged in'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        // Get unread count
        $unreadCount = $this->notificationModel->getUnreadCount($userId);

        // Get latest notifications (limit 5)
        $notifications = $this->notificationModel->getNotificationsForUser($userId, 5);

        return $this->response->setJSON([
            'success' => true,
            'unread_count' => $unreadCount,
            'notifications' => $notifications
        ]);
    }

    /**
     * Mark a notification as read (AJAX endpoint)
     * 
     * @param int $id Notification ID
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function mark_as_read($id)
    {
        // Check if user is logged in
        if (!$this->session->has('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not logged in'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        // Verify the notification belongs to the current user
        $notification = $this->notificationModel->find($id);

        if (!$notification) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Notification not found'
            ])->setStatusCode(404);
        }

        if ($notification['user_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ])->setStatusCode(403);
        }

        // Mark as read
        $result = $this->notificationModel->markAsRead($id);

        if ($result) {
            // Get updated unread count
            $unreadCount = $this->notificationModel->getUnreadCount($userId);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Notification marked as read',
                'unread_count' => $unreadCount
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ])->setStatusCode(500);
        }
    }

    /**
     * Mark all notifications as read for the current user
     * 
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function mark_all_as_read()
    {
        // Check if user is logged in
        if (!$this->session->has('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not logged in'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        // Mark all as read
        $result = $this->notificationModel->markAllAsRead($userId);

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'All notifications marked as read',
                'unread_count' => 0
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to mark notifications as read'
            ])->setStatusCode(500);
        }
    }

    /**
     * Get all unread notifications for the current user
     * 
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function get_unread()
    {
        // Check if user is logged in
        if (!$this->session->has('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User not logged in'
            ])->setStatusCode(401);
        }

        $userId = $this->session->get('user_id');

        // Get unread notifications
        $notifications = $this->notificationModel->getUnreadNotifications($userId);

        return $this->response->setJSON([
            'success' => true,
            'notifications' => $notifications,
            'count' => count($notifications)
        ]);
    }
}

