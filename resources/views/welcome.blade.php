<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegant Responsive Dashboard - Create Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* --- CUSTOM ELEGANT STYLES (Keep existing sidebar/topbar styles) --- */
        
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* 1. Sidebar Styling */
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            padding-top: 20px;
            z-index: 1030;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            border-left: 5px solid transparent;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #34495e;
            border-left-color: #1abc9c;
        }
        
        .sidebar .nav-link.active {
            background-color: #1abc9c;
            border-left-color: #1abc9c;
            font-weight: bold;
        }

        /* Hide sidebar on small screens by default (for mobile responsiveness) */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
        }
        
        /* 2. Main Content and Topbar */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 10px 20px;
        }

        /* 3. Card/Form Styling */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* 4. Custom Button for Submission */
        .btn-create {
            background-color: #1abc9c; /* Elegant green */
            border-color: #1abc9c;
            transition: background-color 0.3s;
        }
        
        .btn-create:hover {
            background-color: #16a085;
            border-color: #16a085;
        }

        /* Input specific styling for a cleaner look */
        .form-control:focus, .form-select:focus {
            border-color: #1abc9c;
            box-shadow: 0 0 0 0.25rem rgba(26, 188, 156, 0.25);
        }
    </style>
</head>
<body>

    <nav id="sidebar" class="sidebar">
        <div class="p-3 text-center">
            <h4 class="text-white">DASHBOARD</h4>
            <hr class="text-white-50">
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="#"><i class="bi bi-calendar-event me-2"></i> Create Event</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-people-fill me-2"></i> Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="bi bi-gear-fill me-2"></i> Settings</a>
            </li>
        </ul>
    </nav>

    <div class="main-content" id="main-content">
        
        <nav class="topbar navbar navbar-expand-lg navbar-light sticky-top">
            <div class="container-fluid">
                <button class="btn btn-outline-secondary sidebar-toggle me-3" type="button" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <h5 class="mb-0 d-none d-sm-block">Create New Event</h5>

                <div class="ms-auto dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://via.placeholder.com/30/007bff/ffffff?text=U" alt="Profile" class="rounded-circle me-1">
                        <span class="d-none d-md-inline">John Doe</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person-circle me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-4">
            
            <div class="card p-4">
                <h4 class="card-title mb-4">Event Details</h4>
                <form action="#" method="post" enctype="multipart/form-data">
                    
                    <div class="row g-3 mb-3">
                        
                        <div class="col-md-6">
                            <label for="event-name" class="form-label fw-bold">Event Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="event-name" placeholder="e.g., Q1 Strategy Session" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="event-date" class="form-label fw-bold">Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="event-date" required>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="event-location" class="form-label fw-bold">Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="event-location" placeholder="e.g., Conference Room B, Zoom" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="event-status" class="form-label fw-bold">Status</label>
                            <select class="form-select" id="event-status">
                                <option selected value="Draft">Draft</option>
                                <option value="Pending">Pending Review</option>
                                <option value="Confirmed">Confirmed</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="event-image" class="form-label fw-bold">Event Banner Image</label>
                        <input class="form-control" type="file" id="event-image" accept="image/*">
                        <small class="form-text text-muted">Upload an attractive image for your event (max 2MB).</small>
                    </div>

                    <div class="mb-4">
                        <label for="event-description" class="form-label fw-bold">Detailed Description</label>
                        <textarea class="form-control" id="event-description" rows="5" placeholder="Provide a summary, agenda, or key details for attendees."></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-create btn-lg text-white px-5 shadow">
                            <i class="bi bi-save me-2"></i> Save Event
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
        
    </div> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const navLinks = document.querySelectorAll('#sidebar .nav-link');

            // 1. Toggle Sidebar when button is clicked
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });

            // 2. Close Sidebar when a link is clicked (on mobile)
            function closeSidebar() {
                // Check against the CSS breakpoint (768px for your media query)
                if (window.innerWidth < 769 && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }

            // Attach the close function to all sidebar navigation links
            navLinks.forEach(link => {
                link.addEventListener('click', closeSidebar);
            });

            // Optional: Close sidebar on window resize
            window.addEventListener('resize', closeSidebar);
        });
    </script>
</body>
</html>