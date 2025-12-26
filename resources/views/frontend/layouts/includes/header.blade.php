<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Navigation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #6c757d;
            --tertiary-color: #3a0ca3;
            --light-bg: #f8f9fa;
            --dark-bg: #212529;
            --light-text: #f8f9fa;
            --dark-text: #212529;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fb;
            margin: 0;
            padding: 0;
        }

        .page-header {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 12px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-wrapper img {
            height: 30px;
        }

        .logo-wrapper .for-dark {
            display: none;
        }

        .toggle-sidebar {
            cursor: pointer;
            margin-left: 20px;
        }

        .toggle-sidebar .line {
            width: 20px;
            height: 2px;
            background-color: #333;
            margin: 4px 0;
            transition: all 0.3s ease;
        }

        .nav-right {
            display: flex;
            justify-content: flex-end;
        }

        .header-right {
            display: flex;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 15px;
        }

        .custom-dropdown {
            position: relative;
        }

        .custom-dropdown > a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-bg);
            color: var(--dark-text);
            text-decoration: none;
            position: relative;
            transition: all 0.3s ease;
        }

        .custom-dropdown > a:hover {
            background: var(--primary-color);
            color: white;
        }

        .custom-dropdown > a svg {
            width: 20px;
            height: 20px;
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 10px;
            padding: 4px 6px;
        }

        .custom-menu {
            position: absolute;
            top: 100%;
            right: 0;
            width: 300px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .custom-dropdown.active .custom-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(5px);
        }

        .custom-menu .title {
            padding: 15px;
            margin: 0;
            color: white;
            border-radius: 8px 8px 0 0;
        }

        .custom-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .custom-menu ul li {
            padding: 15px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .custom-menu ul li:hover {
            background: rgba(67, 97, 238, 0.05);
            border-left: 3px solid var(--primary-color);
        }

        .profile-dropdown {
            margin-left: 10px;
        }

        .profile-dropdown > div:first-child {
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .profile-dropdown > div:first-child:hover {
            background: var(--light-bg);
        }

        .profile-dropdown img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }

        .profile-dropdown .flex-grow-1 h5 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }

        .profile-dropdown .flex-grow-1 span {
            font-size: 12px;
            color: var(--secondary-color);
        }

        .profile-dropdown .custom-menu {
            width: 200px;
        }

        .profile-dropdown .custom-menu a,
        .profile-dropdown .custom-menu button {
            color: var(--dark-text);
            text-decoration: none;
            background: none;
            border: none;
            text-align: left;
            width: 100%;
            padding: 10px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-dropdown .custom-menu a:hover,
        .profile-dropdown .custom-menu button:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }

        .bg-primary-light {
            background-color: var(--primary-color);
        }

        .b-l-primary {
            border-left: 3px solid var(--primary-color);
        }

        .b-t-primary {
            border-top: 1px solid #eee;
        }

        .circle-color {
            color: var(--primary-color);
        }

        .badge-secondary {
            background-color: var(--secondary-color);
        }

        .badge-tertiary {
            background-color: var(--tertiary-color);
        }

        .badge-primary {
            background-color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .header-right {
                gap: 10px;
            }

            .profile-dropdown .flex-grow-1 {
                display: none;
            }

            .custom-menu {
                width: 250px;
                right: -20px;
            }
        }
    </style>
</head>
<body>

<header class="page-header row">
    <div class="logo-wrapper d-flex align-items-center col-auto">
        <a href="{{ url('/') }}">
            <img class="for-light" src="https://via.placeholder.com/150x50/4361ee/ffffff?text=Logo" alt="logo">
            <img class="for-dark" src="https://via.placeholder.com/150x50/212529/ffffff?text=Logo" alt="logo">
        </a>
        <a class="close-btn" href="javascript:void(0)">
            <div class="toggle-sidebar">
                <div class="line"></div>
                <div class="line"></div>
                <div class="line"></div>
            </div>
        </a>
    </div>

    <div class="page-main-header col">
        <div class="nav-right">
            <ul class="header-right">

                <!-- Notifications -->
                <li class="custom-dropdown">
                    <a href="javascript:void(0)">
                        <svg class="svg-color circle-color" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="badge rounded-pill badge-secondary">1</span>
                    </a>
                    <div class="custom-menu notification-dropdown py-0 overflow-hidden">
                        <h5 class="title bg-primary-light">Notifications</h5>
                        <ul class="activity-update">
                            <li class="d-flex align-items-center b-l-primary">
                                <div class="flex-grow-1">
                                    <span>Just Now</span>
                                    <h5>New project assigned</h5>
                                    <h6>Admin</h6>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Messages -->
                <li class="custom-dropdown">
                    <a href="javascript:void(0)">
                        <svg class="svg-color" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span class="badge rounded-pill badge-tertiary">1</span>
                    </a>
                    <div class="custom-menu message-dropdown py-0 overflow-hidden">
                        <h5 class="title bg-primary-light">Messages</h5>
                        <ul>
                            <li class="d-flex b-t-primary">
                                <div class="d-block">
                                    <h5>Meeting Reminder</h5>
                                    <h6><span>5 min ago</span></h6>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Incoming Requests -->
                <li class="custom-dropdown">
                    <a href="javascript:void(0)">
                        <svg class="svg-color" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        <span class="badge rounded-pill badge-primary">1</span>
                    </a>
                    <div class="custom-menu request-dropdown py-0 overflow-hidden">
                        <h5 class="title bg-primary-light">Requests</h5>
                        <ul>
                            <li class="d-flex b-t-primary">
                                <div class="d-block">
                                    <h5>Leave request from John</h5>
                                    <h6><span>1 hour ago</span></h6>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Authenticated User -->
                <li class="profile-dropdown custom-dropdown">
                    <div class="d-flex align-items-center">
                        <img src="https://via.placeholder.com/40x40/4361ee/ffffff?text=U" alt="User" class="rounded-circle">
                        <div class="flex-grow-1 ms-2">
                            <h5>John Doe</h5>
                            <span>john.doe@example.com</span>
                        </div>
                    </div>
                    <div class="custom-menu overflow-hidden">
                        <ul>
                            <li class="d-flex">
                                <a class="ms-2" href="">Account</a>
                            </li>
                            <li class="d-flex">
                                <form method="POST" action="#">
                                    <button type="submit" class="btn btn-link ms-2 p-0">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</header>

<main class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2>Dashboard Content</h2>
                    <p>This is a sample dashboard page to demonstrate the header functionality.</p>
                    <p>Click on the notification, message, and profile icons to see the dropdowns in action.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all dropdown toggles
        const dropdownToggles = document.querySelectorAll('.custom-dropdown > a, .profile-dropdown > div:first-child');

        // Add click event to each dropdown toggle
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();

                // Get the parent dropdown
                const dropdown = this.parentElement;

                // Close all other dropdowns
                document.querySelectorAll('.custom-dropdown').forEach(item => {
                    if (item !== dropdown) {
                        item.classList.remove('active');
                    }
                });

                // Toggle the current dropdown
                dropdown.classList.toggle('active');
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.custom-dropdown').forEach(dropdown => {
                dropdown.classList.remove('active');
            });
        });

        // Prevent dropdowns from closing when clicking inside them
        document.querySelectorAll('.custom-menu').forEach(menu => {
            menu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
</script>

</body>
</html>
