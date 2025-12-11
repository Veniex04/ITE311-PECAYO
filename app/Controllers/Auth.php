<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    // ✅ LOGIN
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getMethod() === 'GET') {
            return view('auth/login');
        }

        if ($this->request->getMethod() === 'POST') {
            if (!$this->validate([
                'email'    => 'required|valid_email',
                'password' => 'required|min_length[6]'
            ])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $userModel = new UserModel();
            $email     = $this->request->getPost('email');
            $password  = $this->request->getPost('password');
            $user      = $userModel->findUserByEmail($email);

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'Email not found.');
            }

            if (!password_verify($password, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Incorrect password.');
            }

            if (isset($user['status']) && $user['status'] !== 'active') {
                return redirect()->back()->with('error', 'Your account is not active. Please contact admin.');
            }

            session()->set([
                'user_id'   => $user['id'],
                'user_name' => $user['name'],
                'user_role' => strtolower($user['role']),
                'logged_in' => true,
            ]);

            return redirect()->to('/dashboard')->with('success', 'You have successfully logged in.');
        }
    }

    // ✅ REGISTER
    public function register()
    {
        if ($this->request->getMethod() === 'GET') {
            return view('auth/register');
        }

        if ($this->request->getMethod() === 'POST') {
            if (!$this->validate([
                'name'              => 'required|min_length[3]|max_length[255]',
                'email'             => 'required|valid_email|is_unique[users.email]',
                'password'          => 'required|min_length[6]',
                'confirm_password'  => 'required|matches[password]',
                'role'              => 'required|in_list[admin,teacher,student]',
            ])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            $userModel = new UserModel();
            $result = $userModel->createAccount([
                'name'     => $this->request->getPost('name'),
                'email'    => $this->request->getPost('email'),
                'password' => $this->request->getPost('password'),
                'role'     => strtolower($this->request->getPost('role')),
            ]);

            if (is_array($result)) {
                return redirect()->back()->withInput()->with('errors', $result);
            }

            return redirect()->to('/auth/login')->with('success', 'Account created successfully. You can now login.');
        }
    }

    // ✅ LOGOUT
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login')->with('success', 'You have been logged out.');
    }

    // ✅ DASHBOARD (Handles AJAX + Page Display)
    public function dashboard()
    {
        $session = session();

        if (!$session->get('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Please login first.');
        }

        $db        = \Config\Database::connect();
        $userModel = new UserModel();

        $userId   = $session->get('user_id');
        $userRole = strtolower($session->get('user_role'));
        $user     = $userModel->find($userId);

        // ✅ Handle AJAX Role Update
        if ($this->request->getMethod() === 'post' && $this->request->isAJAX()) {
            $updateId = $this->request->getPost('id');
            $newRole  = strtolower($this->request->getPost('role'));

            if ($userRole !== 'admin') {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized access.']);
            }

            $validRoles = ['teacher', 'student'];
            if (!empty($updateId) && in_array($newRole, $validRoles)) {
                $updated = $userModel->update($updateId, ['role' => $newRole]);
                if ($updated) {
                    return $this->response->setJSON(['status' => 'success', 'message' => 'Role updated successfully.']);
                } else {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update role.']);
                }
            }

            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid input.']);
        }

        // ✅ Normal Dashboard View
        $users = [];
        $courses = [];
        $deadlines = [];
        $enrolledCourses = [];

        try {
            // ADMIN
            if ($userRole === 'admin') {
                $users = $userModel->select('id, name, email, role')->findAll();
                if ($db->query("SHOW TABLES LIKE 'courses'")->getNumRows() > 0) {
                    $courses = $db->table('courses')->get()->getResultArray();
                    
                    // ✅ Add materials count for each course
                    if ($db->query("SHOW TABLES LIKE 'materials'")->getNumRows() > 0) {
                        foreach ($courses as &$course) {
                            $materialsCount = $db->table('materials')
                                ->where('course_id', $course['id'])
                                ->countAllResults();
                            $course['materials_count'] = $materialsCount;
                        }
                        unset($course); // Break reference
                    } else {
                        // If materials table doesn't exist, set count to 0
                        foreach ($courses as &$course) {
                            $course['materials_count'] = 0;
                        }
                        unset($course);
                    }
                }
            }

            // TEACHER
            elseif ($userRole === 'teacher') {
                if ($db->query("SHOW TABLES LIKE 'courses'")->getNumRows() > 0) {
                    $courses = $db->table('courses')
                        ->where('instructor_id', $userId)
                        ->get()
                        ->getResultArray();
                    
                    // ✅ Add materials count for each course
                    if ($db->query("SHOW TABLES LIKE 'materials'")->getNumRows() > 0) {
                        foreach ($courses as &$course) {
                            $materialsCount = $db->table('materials')
                                ->where('course_id', $course['id'])
                                ->countAllResults();
                            $course['materials_count'] = $materialsCount;
                        }
                        unset($course); // Break reference
                    } else {
                        // If materials table doesn't exist, set count to 0
                        foreach ($courses as &$course) {
                            $course['materials_count'] = 0;
                        }
                        unset($course);
                    }
                }
            }

            // STUDENT
            elseif ($userRole === 'student') {
                if ($db->query("SHOW TABLES LIKE 'courses'")->getNumRows() > 0) {
                    $courses = $db->table('courses')
                        ->select('id, title, description')
                        ->get()
                        ->getResultArray();
                }

                if ($db->query("SHOW TABLES LIKE 'enrollments'")->getNumRows() > 0) {
                    $enrolledCourses = $db->table('enrollments')
                        ->select('courses.id, courses.title, courses.description, enrollments.enrolled_at')
                        ->join('courses', 'enrollments.course_id = courses.id')
                        ->where('enrollments.user_id', $userId)
                        ->get()
                        ->getResultArray();

                    // Add materials count for each enrolled course
                    if ($db->query("SHOW TABLES LIKE 'materials'")->getNumRows() > 0) {
                        foreach ($enrolledCourses as &$course) {
                            $materialsCount = $db->table('materials')
                                ->where('course_id', $course['id'])
                                ->countAllResults();
                            $course['materials_count'] = $materialsCount;
                        }
                    }

                    $enrolledIds = array_column($enrolledCourses, 'id');
                    $courses = array_filter($courses, fn($c) => !in_array($c['id'], $enrolledIds));
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage());
        }

        $stats = $userModel->getDashboardStats($userRole, $userId);

        $data = [
            'title'            => ucfirst($userRole) . ' Dashboard',
            'user'             => $user,
            'user_name'        => $session->get('user_name'),
            'user_role'        => $userRole,
            'users'            => $users,
            'courses'          => $courses,
            'enrolledCourses'  => $enrolledCourses,
            'stats'            => $stats,
            'deadlines'        => $deadlines,
        ];

        return view('auth/dashboard', $data);
    }

    /**
     * Course Materials Management for Admin
     * 
     * @return mixed
     */
    public function courseManagement()
    {
        $session = session();

        if (!$session->get('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Please login first.');
        }

        $userRole = strtolower($session->get('user_role'));
        
        // Only admins can access course management
        if ($userRole !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Admin privileges required.');
        }

        $db = \Config\Database::connect();
        $userModel = new UserModel();

        // Get all courses with instructor information
        $courses = [];
        if ($db->query("SHOW TABLES LIKE 'courses'")->getNumRows() > 0) {
            $courses = $db->table('courses')
                ->select('courses.*, users.name as instructor_name')
                ->join('users', 'users.id = courses.instructor_id', 'left')
                ->orderBy('courses.created_at', 'DESC')
                ->get()
                ->getResultArray();
        }

        // Get materials count for each course
        if ($db->query("SHOW TABLES LIKE 'materials'")->getNumRows() > 0) {
            foreach ($courses as &$course) {
                $materialsCount = $db->table('materials')
                    ->where('course_id', $course['id'])
                    ->countAllResults();
                $course['materials_count'] = $materialsCount;
            }
        }

        $data = [
            'title' => 'Course Materials Management',
            'user_name' => $session->get('user_name'),
            'user_role' => $userRole,
            'courses' => $courses,
        ];

        return view('admin/course_management', $data);
    }

    /**
     * Return single user data (AJAX) for admin edit
     */
    public function getUser($id = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Please login first.']);
        }

        if (strtolower($session->get('user_role')) !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Access denied.']);
        }

        if (empty($id)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid user id.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'User not found.']);
        }

        // don't expose password
        unset($user['password']);

        return $this->response->setJSON(['status' => 'success', 'data' => $user]);
    }

    /**
     * Update user (AJAX POST) by admin
     */
    public function updateUser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login first.']);
        }

        if (strtolower($session->get('user_role')) !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied.']);
        }

        $id = $this->request->getPost('id');
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
            $role = strtolower($this->request->getPost('role'));
        $status = $this->request->getPost('status') ?? 'active';

        // For Edit action: role changes are limited to teacher or student
        if (empty($id) || empty($name) || empty($email) || !in_array($role, ['teacher', 'student'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing or invalid fields.']);
        }

        $userModel = new UserModel();
        $existing = $userModel->find($id);
        if (!$existing) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }

        // Check if email is changing and unique
        if ($existing['email'] !== $email) {
            $other = $userModel->where('email', $email)->first();
            if ($other) {
                return $this->response->setJSON(['success' => false, 'message' => 'Email already in use by another account.']);
            }
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'status' => $status
        ];

        // Only update password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        $result = $userModel->updateUser($id, $data);
        if ($result) {
            $user = $userModel->find($id);
            unset($user['password']); // Don't send password back
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'User updated successfully',
                'user' => $user
            ]);
        }

        return $this->response->setJSON([
            'success' => false, 
            'message' => 'Failed to update user',
            'errors' => $userModel->errors()
        ]);
    }

    /**
     * Delete user (AJAX POST) by admin
     */
    public function deleteUser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login first.']);
        }

        if (strtolower($session->get('user_role')) !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied.']);
        }

        $id = $this->request->getPost('id');
        if (empty($id)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid user id.']);
        }

        // Prevent admin from deleting self
        if ($session->get('user_id') == $id) {
            return $this->response->setJSON(['success' => false, 'message' => 'You cannot delete your own account.']);
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);
        if (!$user) {
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.']);
        }

        $deleted = $userModel->deleteUser($id);
        if ($deleted) {
            return $this->response->setJSON(['success' => true, 'message' => 'User deleted successfully.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete user.']);
    }

    /**
     * Toggle user status (AJAX POST) by admin
     */
    public function toggleUserStatus()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login first.']);
        }

        if (strtolower($session->get('user_role')) !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied.']);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
        }

        $userModel = new UserModel();
        $id = $this->request->getPost('id');
        $currentStatus = $this->request->getPost('status');
        
        // Prevent deactivating yourself
        if ($id == $session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'You cannot deactivate your own account'
            ]);
        }

        $result = $userModel->toggleUserStatus($id, $currentStatus);
        
        if ($result) {
            $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';
            return $this->response->setJSON([
                'success' => true, 
                'message' => 'User status updated successfully',
                'newStatus' => $newStatus,
                'statusText' => ucfirst($newStatus)
            ]);
        }

        return $this->response->setJSON([
            'success' => false, 
            'message' => 'Failed to update user status',
            'errors' => $userModel->errors()
        ]);
    }

    /**
     * Create new user (AJAX POST) by admin
     */
    public function createUser()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login first.']);
        }

        if (strtolower($session->get('user_role')) !== 'admin') {
            return $this->response->setJSON(['success' => false, 'message' => 'Access denied.']);
        }

        // Get form data
        $name = trim($this->request->getPost('name'));
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');
        $role = strtolower(trim($this->request->getPost('role')));
        $status = 'active'; // Default status

        // Basic validation
        if (empty($name) || empty($email) || empty($password) || empty($role)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'All fields are required.'
            ]);
        }

        // Validate role
        if (!in_array($role, ['admin', 'teacher', 'student'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid user role.'
            ]);
        }

        $userModel = new UserModel();

        // Check if email already exists
        if ($userModel->where('email', $email)->countAllResults() > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Email already exists.'
            ]);
        }

        // Prepare user data
        $userData = [
            'name' => $name,
            'email' => $email,
            'password' => $password, // The model will handle password hashing
            'role' => $role,
            'status' => $status
        ];

        // Save to database
        try {
            $userId = $userModel->createAccount($userData);
            
            if ($userId) {
                // Get the created user data (without password)
                $user = $userModel->find($userId);
                unset($user['password']);
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'User created successfully.',
                    'user' => $user
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to create user.',
                    'errors' => $userModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }
}
