<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root{
            --inst-1: #f09433;
            --inst-2: #e6683c;
            --inst-3: #dc2743;
            --inst-4: #cc2366;
            --inst-5: #bc1888;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f6f9;
            margin-bottom: 60px;
        }

        /* Navbar with Instagram gradient */
        .topbar {
            background: linear-gradient(45deg, var(--inst-1), var(--inst-2), var(--inst-3), var(--inst-4), var(--inst-5));
            color: #fff;
            padding: 10px 0;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            margin-bottom: 24px;
        }

        .topbar .brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
            text-decoration: none;
        }

        /* Notification Badge Styling */
        #notificationBadge {
            font-size: 0.65rem;
            padding: 0.25em 0.5em;
            top: -5px;
            right: -10px;
        }

        .content-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 22px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
        }

        .welcome-row {
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap: 16px;
            flex-wrap:wrap;
        }

        .welcome {
            display:flex;
            align-items: center;
            gap: 14px;
        }

        .avatar {
            width:64px;
            height:64px;
            border-radius:12px;
            background: linear-gradient(135deg, rgba(255,255,255,0.25), rgba(255,255,255,0.1));
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.5rem;
            color:#fff;
        }

        .role-badge {
            border-radius: 999px;
            padding: 6px 12px;
            color: white;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .role-admin { background: #9b1b6f; }
        .role-teacher { background: #cc5a3c; }
        .role-student { background: #3b82f6; }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            transition: transform .18s ease;
        }
        .stat-card:hover { transform: translateY(-6px); }

        .stat-icon {
            font-size: 1.6rem;
            color: var(--inst-3);
        }

        .course-card {
            border: 1px solid #eef2f7;
            border-radius: 12px;
            transition: all .2s ease;
            background: #fff;
        }
        .course-card:hover{
            border-color: var(--inst-3);
            box-shadow: 0 6px 18px rgba(220,39,67,0.06);
            transform: translateY(-3px);
        }

        .btn-enroll {
            background: linear-gradient(45deg, var(--inst-1), var(--inst-3));
            border: none;
            color: white;
            font-weight: 600;
        }

        .empty-state { text-align:center; padding:2.5rem 1rem; color:#6c757d; }

        .alert {
            border-radius: 10px;
        }

        /* Responsive tweaks */
        @media (max-width: 767px) {
            .welcome { flex-direction:column; align-items:flex-start; gap:8px; }
            .avatar { width:56px; height:56px; }
        }
    </style>
</head>
<body>

<!-- Topbar -->
<nav class="topbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="<?= site_url() ?>" class="brand">LMS</a>
        <div class="d-flex align-items-center gap-3">
            <!-- Notifications Dropdown -->
            <div class="dropdown">
                <a href="#" class="text-white text-decoration-none position-relative" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill"></i>
                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" id="notificationBadge" style="display: none; font-size: 0.7rem;">0</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
                    <li class="dropdown-header d-flex justify-content-between align-items-center">
                        <span><strong>Notifications</strong></span>
                        <button class="btn btn-sm btn-link text-primary p-0" id="markAllRead" style="display: none;">Mark all as read</button>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li id="notificationList">
                        <div class="text-center p-3 text-muted">
                            <i class="bi bi-bell-slash"></i> No notifications
                        </div>
                    </li>
                </ul>
            </div>
            
            <a href="<?= site_url('profile') ?>" class="text-white text-decoration-none"><i class="bi bi-person-circle"></i> Profile</a>
            <a href="<?= site_url('logout') ?>" class="text-white text-decoration-none"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="content-wrapper">

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- Welcome -->
        <div class="welcome-row mb-4">
            <div class="welcome">
                <div class="avatar" style="background: linear-gradient(135deg,var(--inst-4),var(--inst-5));">
                    <i class="bi bi-laptop"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">Welcome, <?= esc($user_name ?? session('name') ?? 'User') ?> 🎉</h3>
                    <?php
                        $displayRole = $user_role ?? session('user_role') ?? 'student';
                        $roleClass = $displayRole === 'admin' ? 'role-admin' : ($displayRole === 'teacher' ? 'role-teacher' : 'role-student');
                    ?>
                    <p class="mb-0 text-muted">Role: <span class="role-badge <?= $roleClass ?>"><?= ucfirst(esc($displayRole)) ?></span></p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="<?= site_url('profile') ?>" class="btn btn-outline-primary">Profile</a>
                <a href="<?= site_url('settings') ?>" class="btn btn-outline-secondary">Settings</a>
            </div>
        </div>

        <!-- Role-specific quick stats -->
        <div class="row">
            <?php if ($displayRole === 'admin'): ?>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-people-fill"></i></div>
                        <small class="text-muted">Total Users</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['total_users'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-book-half"></i></div>
                        <small class="text-muted">Total Courses</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['total_courses'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-mortarboard-fill"></i></div>
                        <small class="text-muted">Active Students</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['active_students'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-person-badge-fill"></i></div>
                        <small class="text-muted">Active Teachers</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['active_teachers'] ?? 0) ?></div>
                    </div>
                </div>

            <?php elseif ($displayRole === 'teacher'): ?>
                <div class="col-md-4 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-journal-bookmark-fill"></i></div>
                        <small class="text-muted">My Courses</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['my_courses'] ?? 0) ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-md-6 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-journal-bookmark"></i></div>
                        <small class="text-muted">My Enrolled Courses</small>
                        <div class="h4 fw-bold mb-0"><?= esc($stats['my_courses'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card stat-card p-3 text-center">
                        <div class="stat-icon mb-1"><i class="bi bi-clock-history"></i></div>
                        <small class="text-muted">Upcoming Deadlines</small>
                        <div class="h4 fw-bold mb-0"><?= esc(isset($deadlines) ? count($deadlines) : 0) ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Main panels -->
        <div class="row mt-4">
            <?php if ($displayRole === 'admin'): ?>
                <!-- Admin Course Management -->
                <div class="col-12 mb-3">
                    <div class="card p-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="mb-0"><i class="bi bi-folder2-open"></i> Course Materials Management</h5>
                            <a href="<?= site_url('admin/course-management') ?>" class="btn btn-gradient">
                                <i class="bi bi-gear"></i> Manage Course Materials
                            </a>
                        </div>
                        <p class="text-muted mb-3">Upload and manage course materials for all courses. Students can view and download materials from their enrolled courses.</p>
                        
                        <?php if (!empty($courses)): ?>
                            <div class="row">
                                <?php foreach (array_slice($courses, 0, 3) as $course): ?>
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
                                            <div>
                                                <div class="fw-semibold"><?= esc($course['title']) ?></div>
                                                <small class="text-muted">
                                                    <?php 
                                                    $materialsCount = 0;
                                                    if (isset($course['materials_count'])) {
                                                        $materialsCount = $course['materials_count'];
                                                    }
                                                    echo $materialsCount . ' materials';
                                                    ?>
                                                </small>
                                            </div>
                                            <a href="<?= site_url('materials/upload/' . $course['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-upload"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-3">
                                <i class="bi bi-folder-x text-muted" style="font-size: 2rem;"></i>
                                <p class="text-muted mt-2">No courses available</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Admin System Overview -->
                <div class="col-12 mb-3">
                    <div class="card p-3">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h5 class="mb-0">Manage Users</h5>
                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted"></small>
                                <button class="btn btn-sm btn-primary" id="openCreateUserBtn"><i class="bi bi-plus-circle"></i> Add User</button>
                            </div>
                        </div>

                        <?php if (!empty($users)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Current Role</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $u): ?>
                                            <tr>
                                                <td><?= esc($u['name']) ?></td>
                                                <td><?= esc($u['email']) ?></td>
                                                <td><strong><?= ucfirst(esc($u['role'])) ?></strong></td>
                                                    <td>
                                                        <div class="d-flex gap-2">
                                                            <button class="btn btn-sm btn-outline-secondary edit-user-btn" data-user-id="<?= $u['id'] ?>">
                                                                <i class="bi bi-pencil"></i> Edit
                                                            </button>
                                                            <?php if (session()->get('user_id') != $u['id']): ?>
                                                                <button class="btn btn-sm btn-outline-danger delete-user-btn" data-user-id="<?= $u['id'] ?>">
                                                                    <i class="bi bi-trash"></i> Delete
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                                                                <!-- Create User Modal -->
                                                                <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog modal-dialog-centered">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="createUserModalLabel">Add New User</h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <form id="createUserForm" action="<?= site_url('auth/createUser') ?>" method="post">
                                                                                    <?= csrf_field() ?>
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label">Name</label>
                                                                                        <input type="text" class="form-control" id="createUserName" name="name" required>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label">Email</label>
                                                                                        <input type="email" class="form-control" id="createUserEmail" name="email" required>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label">Role</label>
                                                                                        <select class="form-select" id="createUserRole" name="role">
                                                                                            <option value="admin">Admin</option>
                                                                                            <option value="teacher">Teacher</option>
                                                                                            <option value="student" selected>Student</option>
                                                                                        </select>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <label class="form-label">Password</label>
                                                                                        <input type="password" class="form-control" id="createUserPassword" name="password" required>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                                <button type="submit" form="createUserForm" class="btn btn-primary" id="saveCreateUserBtn">Create User</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No users found.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php elseif ($displayRole === 'teacher'): ?>
                <!-- Teacher: Courses & Students -->
                <div class="col-12 mb-3">
                    <div class="card p-3">
                        <h5 class="mb-2">My Courses & Enrolled Students</h5>
                        <?php if (!empty($courses)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Course Name</th>
                                            <th>Students Enrolled</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $db = \Config\Database::connect();
                                            foreach ($courses as $index => $c): 
                                                $courseId = $c['id'];
                                                $students = $db->table('enrollments')
                                                    ->select('users.name, users.email')
                                                    ->join('users', 'users.id = enrollments.user_id')
                                                    ->where('enrollments.course_id', $courseId)
                                                    ->get()->getResultArray();
                                        ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td><?= esc($c['name'] ?? $c['title'] ?? 'Unnamed Course') ?></td>
                                                <td><?= count($students) ?></td>
                                                <td>
                                                    <?php if (count($students) > 0): ?>
                                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="collapse" data-bs-target="#students-<?= $courseId ?>">View Students</button>
                                                    <?php else: ?>
                                                        <span class="text-muted">No Enrolled Students</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>

                                            <?php if (count($students) > 0): ?>
                                                <tr id="students-<?= $courseId ?>" class="collapse bg-light">
                                                    <td colspan="4">
                                                        <ul class="mb-0">
                                                            <?php foreach ($students as $s): ?>
                                                                <li><?= esc($s['name']) ?> (<?= esc($s['email']) ?>)</li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No courses found.</p>
                        <?php endif; ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Student: Enrolled Courses & Available Courses -->
                <div class="col-lg-6 mb-3">
                    <div class="card p-3 h-100">
                        <h5 class="mb-2">My Enrolled Courses</h5>
                        <ul class="list-group list-group-flush" id="enrolledCoursesList">
                            <?php if (!empty($enrolledCourses)): ?>
                                <?php foreach ($enrolledCourses as $course): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold"><?= esc($course['title'] ?? $course['name'] ?? 'Unknown Course') ?></div>
                                            <small class="text-muted">
                                                Enrolled <?= isset($course['enrolled_at']) ? date('M d, Y', strtotime($course['enrolled_at'])) : '' ?>
                                                <?php if (isset($course['materials_count'])): ?>
                                                    • <?= $course['materials_count'] ?> material<?= $course['materials_count'] !== 1 ? 's' : '' ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <a href="<?= site_url('materials/list/' . $course['id']) ?>" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="View Materials">
                                                <i class="bi bi-folder2-open"></i>
                                                Materials
                                            </a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item text-muted no-enrollment-msg">You are not enrolled in any course yet.</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6 mb-3">
                    <div class="card p-3 h-100">
                        <h5 class="mb-2">Available Courses</h5>
                        <div id="availableCoursesContainer">
                            <?php if (!empty($courses)): ?>
                                <div class="row">
                                    <?php foreach ($courses as $course): ?>
                                        <div class="col-md-12 mb-2">
                                            <div class="course-card p-3 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="course-title fw-semibold"><?= esc($course['title'] ?? $course['name'] ?? 'Unknown Course') ?></div>
                                                    <div class="text-muted small"><?= esc($course['description'] ?? '') ?></div>
                                                </div>
                                                <div>
                                                    <button class="btn btn-enroll enroll-btn" data-course-id="<?= esc($course['id']) ?>" id="enroll-btn-<?= esc($course['id']) ?>">
                                                        <i class="bi bi-plus-circle"></i> Enroll
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="bi bi-check-circle" style="font-size:2.2rem;"></i>
                                    <h5 class="mt-2">No available courses</h5>
                                    <p class="mb-0">Please check back later.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div id="alertBox" class="alert mt-3 d-none"></div>

                <div class="col-12">
                    <div class="alert alert-info mt-2">
                        Welcome to your student dashboard! Use the navigation above to explore your courses and deadlines.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1200;"></div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" action="<?= site_url('auth/updateUser') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="editUserId">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="editUserName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="editUserEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" id="editUserRole" name="role">
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (leave blank to keep current)</label>
                        <input type="password" class="form-control" id="editUserPassword" name="password">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editUserForm" class="btn btn-primary" id="saveEditUserBtn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(function(){
    // Enroll AJAX (jQuery)
    $(document).on('click', '.enroll-btn', function(e){
        e.preventDefault();
        const $btn = $(this);
        const courseId = $btn.data('course-id');
        if (!courseId) return;

        const original = $btn.html();
        $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Enrolling...');

        $.ajax({
            url: "<?= base_url('course/enroll') ?>",
            method: "POST",
            data: {
                course_id: courseId,
                <?= csrf_token() ?>: "<?= csrf_hash() ?>"
            },
            dataType: "json"
        }).done(function(res){
            if (res.status === 'success' || res.status === true) {
                showBootstrapAlert('success', 'Success!', res.message || 'Enrolled successfully.');
                // disable/hide button
                $btn.hide();
                // update enrolled list UI
                $('#enrolledCoursesList').find('.no-enrollment-msg').remove();
                $('#enrolledCoursesList').append('<li class="list-group-item d-flex justify-content-between align-items-center">' + escapeHtml(res.course_title || 'New Course') + '<small class="text-muted">' + (res.enrollment_date ? res.enrollment_date : '') + '</small></li>');
            } else {
                showBootstrapAlert('danger', 'Error', res.message || 'Failed to enroll.');
                $btn.prop('disabled', false).html(original);
            }
        }).fail(function(){
            showBootstrapAlert('danger', 'Error', 'Server error. Please try again.');
            $btn.prop('disabled', false).html(original);
        });
    });

    // (Role change via Actions handled in Edit modal)

    // Admin: Edit User (open modal)
    $(document).on('click', '.edit-user-btn', function(e){
        e.preventDefault();
        const $btn = $(this);
        const id = $btn.data('user-id');
        if (!id) return;

        // Show loading state
        $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Loading...');

        $.ajax({
            url: '<?= site_url('auth/getUser') ?>/' + id,
            type: 'GET',
            dataType: 'json'
        }).done(function(res){
            if (res.status === 'success' || res.success === true) {
                const user = res.data || res.user;
                if (user) {
                    // Populate the form
                    $('#editUserId').val(user.id);
                    $('#editUserName').val(user.name);
                    $('#editUserEmail').val(user.email);
                    $('#editUserRole').val(user.role);
                    $('#editUserPassword').val(''); // Clear password field for security
                    
                    // Show the modal
                    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
                    editModal.show();
                } else {
                    showBootstrapAlert('warning', 'Warning', 'User data not found');
                }
            } else {
                showBootstrapAlert('danger', 'Error', res.message || 'Failed to load user data');
            }
        }).fail(function(xhr){
            const errorMsg = xhr.responseJSON?.message || 'Server error while loading user data';
            showBootstrapAlert('danger', 'Error', errorMsg);
        }).always(function(){
            $btn.prop('disabled', false).html('<i class="bi bi-pencil"></i> Edit');
        });
    });

    // Admin: Save user edits
    $(document).on('click', '#saveEditUserBtn', function(e){
        e.preventDefault();
        const $btn = $(this);
        const $form = $('#editUserForm');
        
        // Get form data
        const formData = new FormData($form[0]);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        
        // Remove password if empty
        if (!formData.get('password')) {
            formData.delete('password');
        }
        
        console.log('Sending form data:', Object.fromEntries(formData));
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

        $.ajax({
            url: '<?= site_url('auth/updateUser') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                console.log('Update response:', response);
                if (response.status === 'success' || response.success === true) {
                    const user = response.user || response.data || Object.fromEntries(formData);
                    const $row = $(`button.edit-user-btn[data-user-id="${user.id}"]`).closest('tr');
                    
                    // Update the row with new data
                    if ($row.length) {
                        $row.find('td:eq(0)').text(user.name || formData.get('name'));
                        $row.find('td:eq(1)').text(user.email || formData.get('email'));
                        $row.find('td:eq(2)').html(`<span class="badge bg-${user.role === 'admin' ? 'danger' : (user.role === 'teacher' ? 'warning' : 'primary')}">${capitalize(user.role || formData.get('role'))}</span>`);
                    }

                    showBootstrapAlert('success', 'Success', response.message || 'User updated successfully');
                    
                    // Close the modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
                    if (modal) modal.hide();
                } else {
                    showBootstrapAlert('danger', 'Error', response.message || 'Failed to update user');
                }
            },
            error: function(xhr, status, error) {
                console.error('Update error:', xhr.responseText);
                let errorMsg = 'Server error while updating user';
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMsg = response.message || errorMsg;
                } catch (e) {
                    errorMsg = xhr.responseText || errorMsg;
                }
                showBootstrapAlert('danger', 'Error', errorMsg);
            },
            complete: function() {
                $btn.prop('disabled', false).html('Save changes');
            }
        });
    });

    // Admin: Delete user
    $(document).on('click', '.delete-user-btn', function(e){
        e.preventDefault();
        const $btn = $(this);
        const id = $btn.data('user-id');
        
        if (!id) {
            console.error('No user ID found for deletion');
            return;
        }
        
        if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
            return;
        }

        // Store the row for removal if successful
        const $row = $btn.closest('tr');
        
        // Show loading state
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...');
        
        console.log('Deleting user with ID:', id);
        
        $.ajax({
            url: '<?= site_url('auth/deleteUser') ?>',
            type: 'POST',
            data: {
                id: id,
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            dataType: 'json',
            success: function(response) {
                console.log('Delete response:', response);
                if (response.status === 'success' || response.success === true) {
                    // Remove the row from the table with animation
                    $row.fadeOut(400, function() {
                        $(this).remove();
                        // Check if table is empty
                        if ($('table tbody tr').length === 0) {
                            $('table').replaceWith('<div class="alert alert-info">No users found.</div>');
                        }
                    });
                    showBootstrapAlert('success', 'Success', response.message || 'User deleted successfully');
                } else {
                    showBootstrapAlert('danger', 'Error', response.message || 'Failed to delete user');
                    $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
                }
            },
            error: function(xhr, status, error) {
                console.error('Delete error:', xhr.responseText);
                let errorMsg = 'Server error while deleting user';
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMsg = response.message || errorMsg;
                } catch (e) {
                    errorMsg = xhr.responseText || errorMsg;
                }
                showBootstrapAlert('danger', 'Error', errorMsg);
                $btn.prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
            }
        });
    });

    // Admin: Open create user modal
    $('#openCreateUserBtn').on('click', function(){
        $('#createUserForm')[0].reset();
        var myModal = new bootstrap.Modal(document.getElementById('createUserModal'));
        myModal.show();
    });

    // Admin: Save create user
    $('#saveCreateUserBtn').on('click', function(e){
        e.preventDefault();
        const $btn = $(this);
        const data = {
            name: $('#createUserName').val(),
            email: $('#createUserEmail').val(),
            role: $('#createUserRole').val(),
            password: $('#createUserPassword').val(),
            <?= csrf_token() ?>: "<?= csrf_hash() ?>"
        };

        $btn.prop('disabled', true).text('Creating...');

        $.ajax({
            url: '<?= base_url('auth/createUser') ?>',
            type: 'POST',
            data: data,
            dataType: 'json'
        }).done(function(res){
            if (res.status === 'success' || res.success === true) {
                const u = res.data ?? res.user;
                // append to users table
                const actions = `<div class="d-flex gap-2">` +
                    `<button class="btn btn-sm btn-outline-secondary edit-user-btn" data-user-id="${u.id}"><i class="bi bi-pencil"></i> Edit</button>` +
                    `<button class="btn btn-sm btn-outline-danger delete-user-btn" data-user-id="${u.id}"><i class="bi bi-trash"></i> Delete</button>` +
                    `</div>`;

                const row = `<tr>` +
                    `<td>${escapeHtml(u.name)}</td>` +
                    `<td>${escapeHtml(u.email)}</td>` +
                    `<td><strong>${capitalize(u.role)}</strong></td>` +
                    `<td>${actions}</td>` +
                    `</tr>`;

                $('table.table tbody').first().prepend(row);
                showBootstrapAlert('success', 'Created', res.message || 'User created');
                var myModalEl = document.getElementById('createUserModal');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                if (modal) modal.hide();
            } else {
                showBootstrapAlert('danger', 'Error', res.message || 'Failed to create user.');
            }
        }).fail(function(){
            showBootstrapAlert('danger', 'Error', 'Server error while creating user.');
        }).always(function(){
            $btn.prop('disabled', false).text('Create User');
        });
    });

    // ==================== NOTIFICATION SYSTEM ====================
    
    // Function to fetch and display notifications
    function fetchNotifications() {
        $.ajax({
            url: '<?= base_url('notifications') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update badge count
                    const count = response.unread_count;
                    if (count > 0) {
                        $('#notificationBadge').text(count).show();
                        $('#markAllRead').show();
                    } else {
                        $('#notificationBadge').hide();
                        $('#markAllRead').hide();
                    }

                    // Update notification list
                    const notificationList = $('#notificationList');
                    notificationList.empty();

                    if (response.notifications && response.notifications.length > 0) {
                        response.notifications.forEach(function(notification) {
                            const isRead = notification.is_read == 1;
                            const alertClass = isRead ? 'alert-secondary' : 'alert-info';
                            const readBadge = isRead ? '<span class="badge bg-secondary">Read</span>' : '';
                            
                            const notificationItem = `
                                <li class="px-3 py-2 notification-item" data-id="${notification.id}">
                                    <div class="alert ${alertClass} mb-2 position-relative" style="font-size: 0.9rem;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <p class="mb-1">${escapeHtml(notification.message)}</p>
                                                <small class="text-muted">
                                                    <i class="bi bi-clock"></i> ${formatDateTime(notification.created_at)}
                                                </small>
                                                ${readBadge}
                                            </div>
                                        </div>
                                        ${!isRead ? `
                                        <button class="btn btn-sm btn-success mt-2 mark-read-btn" data-id="${notification.id}">
                                            <i class="bi bi-check-circle"></i> Mark as Read
                                        </button>
                                        ` : ''}
                                    </div>
                                </li>
                            `;
                            notificationList.append(notificationItem);
                        });
                    } else {
                        notificationList.html(`
                            <div class="text-center p-3 text-muted">
                                <i class="bi bi-bell-slash"></i> No notifications
                            </div>
                        `);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching notifications:', error);
            }
        });
    }

    // Function to format datetime
    function formatDateTime(datetime) {
        if (!datetime) return '';
        const date = new Date(datetime);
        const now = new Date();
        const diff = Math.floor((now - date) / 1000); // difference in seconds

        if (diff < 60) return 'Just now';
        if (diff < 3600) return Math.floor(diff / 60) + ' minutes ago';
        if (diff < 86400) return Math.floor(diff / 3600) + ' hours ago';
        if (diff < 604800) return Math.floor(diff / 86400) + ' days ago';
        
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
    }

    // Mark single notification as read
    $(document).on('click', '.mark-read-btn', function(e) {
        e.preventDefault();
        const notificationId = $(this).data('id');
        
        $.ajax({
            url: '<?= base_url('notifications/mark_read') ?>/' + notificationId,
            type: 'POST',
            dataType: 'json',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(response) {
                if (response.success) {
                    // Refresh notifications
                    fetchNotifications();
                    showBootstrapAlert('success', 'Success', 'Notification marked as read!');
                } else {
                    showBootstrapAlert('danger', 'Error', 'Failed to mark notification as read');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error marking notification as read:', error);
                showBootstrapAlert('danger', 'Error', 'Failed to mark notification as read');
            }
        });
    });

    // Mark all notifications as read
    $('#markAllRead').on('click', function(e) {
        e.preventDefault();
        
        if (!confirm('Mark all notifications as read?')) {
            return;
        }
        
        $.ajax({
            url: '<?= base_url('notifications/mark_all_read') ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(response) {
                if (response.success) {
                    fetchNotifications();
                    showBootstrapAlert('success', 'Success', 'All notifications marked as read!');
                } else {
                    showBootstrapAlert('danger', 'Error', 'Failed to mark all notifications as read');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error marking all notifications as read:', error);
                showBootstrapAlert('danger', 'Error', 'Failed to mark all notifications as read');
            }
        });
    });

    // Fetch notifications on page load
    fetchNotifications();
    
    // Auto-refresh notifications every 60 seconds
    setInterval(fetchNotifications, 60000);
    
    // ==================== END NOTIFICATION SYSTEM ====================
});

// Utility: show bootstrap alert inside content wrapper
function showBootstrapAlert(type, title, message){
    const id = 'alert-' + Date.now();
    const html = `<div class="alert alert-${type} alert-dismissible fade show" id="${id}" role="alert">
        <strong>${title}</strong> ${escapeHtml(message)}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>`;
    $('.content-wrapper').prepend(html);
    setTimeout(function(){ $('#' + id).alert('close'); }, 4500);
}

// Utility function to escape HTML (prevents XSS)
function escapeHtml(unsafe) {
    if (typeof unsafe !== 'string') return unsafe;
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

// Utility function to capitalize first letter
function capitalize(s) {
    return s ? s.charAt(0).toUpperCase() + s.slice(1).toLowerCase() : '';
}
</script>

</body>
</html>
