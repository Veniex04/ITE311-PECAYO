<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>LMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8f9fa;
    }

    /* Navbar with Instagram gradient */
    .navbar {
      background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    }

    .navbar-brand,  
    .nav-link,
    .dropdown-item {
      color: white !important;
    }

    .nav-link:hover,
    .dropdown-item:hover {
      color: #ffd1dc !important;
    }

    .dropdown-menu {
      background-color: #cc2366;
      border: none;
    }

    .navbar-toggler {
      background-color: white;
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.6rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .bi {
      vertical-align: -0.125em;
      margin-right: 5px;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 70px 20px; /* reduced from 120px to 70px */
      color: #fff;
      background: linear-gradient(135deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
      border-radius: 0 0 25px 25px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .hero h1 {
      font-size: 2.4rem; /* smaller and balanced */
      font-weight: 700;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 1.1rem;
      opacity: 0.95;
    }

    /* Content Wrapper */
    .content-wrapper {
      margin-top: 40px;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    footer {
      margin-top: 60px;
      background: rgba(33, 37, 41, 0.95);
      color: #bbb;
      padding: 25px 0;
      text-align: center;
      font-size: 0.95rem;
    }

    footer a {
      color: #f8f9fa;
      text-decoration: none;
      margin: 0 10px;
      transition: color 0.3s ease;
    }

    footer a:hover {
      color: #dc2743;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('/') ?>"><i class="bi bi-mortarboard-fill"></i>LMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon text-light"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= service('uri')->getSegment(1)==''?'active':'' ?>" href="<?= base_url('/') ?>"><i class="bi bi-house-door-fill"></i>Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= service('uri')->getSegment(1)=='about'?'active':'' ?>" href="<?= base_url('about') ?>"><i class="bi bi-info-circle-fill"></i>About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= service('uri')->getSegment(1)=='contact'?'active':'' ?>" href="<?= base_url('contact') ?>"><i class="bi bi-envelope-fill"></i>Contact</a>
        </li>

        <?php $logged = session()->get('isLoggedIn'); ?>
        <?php if ($logged): ?>
          <!-- Notifications Dropdown -->
          <li class="nav-item dropdown">
            <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" id="notificationDropdown">
              <i class="bi bi-bell-fill"></i>
              <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" id="notificationBadge" style="display: none; font-size: 0.7rem;">0</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
              <li class="dropdown-header d-flex justify-content-between align-items-center">
                <span><strong>Notifications</strong></span>
                <button class="btn btn-sm btn-link text-white p-0" id="markAllRead" style="display: none;">Mark all as read</button>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li id="notificationList">
                <div class="text-center p-3 text-white-50">
                  <i class="bi bi-bell-slash"></i> No notifications
                </div>
              </li>
            </ul>
          </li>
          
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>Profile
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= base_url('settings') ?>"><i class="bi bi-gear-fill"></i> Settings</a></li>
              <li><a class="dropdown-item" href="<?= base_url('help') ?>"><i class="bi bi-question-circle-fill"></i> Help</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)=='login'?'active':'' ?>" href="<?= base_url('login') ?>"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
          <li class="nav-item"><a class="nav-link <?= service('uri')->getSegment(1)=='register'?'active':'' ?>" href="<?= base_url('register') ?>"><i class="bi bi-person-plus-fill"></i> Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero">
  <div class="container">
    <h1>Welcome to LMS</h1>
    <p>Empowering Learning Through Technology</p>
  </div>
</div>

<!-- Content Wrapper -->
<div class="container">
  <div class="content-wrapper">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; <?= date('Y') ?> LMS — All Rights Reserved.</p>
    <div>
      <a href="<?= base_url('privacy') ?>">Privacy Policy</a> | 
      <a href="<?= base_url('terms') ?>">Terms of Service</a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Notification System JavaScript -->
<script>
$(document).ready(function() {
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
                                                <p class="mb-1">${notification.message}</p>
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
                            <div class="text-center p-3 text-white-50">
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
                    // Remove the notification from the list or refresh
                    fetchNotifications();
                    console.log('Notification marked as read');
                } else {
                    console.error('Failed to mark notification as read');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error marking notification as read:', error);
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
                    console.log('All notifications marked as read');
                } else {
                    console.error('Failed to mark all notifications as read');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error marking all notifications as read:', error);
            }
        });
    });

    // Fetch notifications on page load
    <?php if (session()->get('isLoggedIn')): ?>
    fetchNotifications();
    
    // Auto-refresh notifications every 60 seconds
    setInterval(fetchNotifications, 60000);
    <?php endif; ?>
});
</script>
</body>
</html>
