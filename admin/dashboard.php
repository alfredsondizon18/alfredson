<?php
require_once __DIR__ . '/controllers/AuthController.php';
AuthController::requireAuth();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio Dashboard</title>

    <link rel="stylesheet" href="../assets/css/dashboard.css?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">

            <div class="brand">
                <div class="logo">AD.</div>

                <div class="brand-text">
                    <h3>Portfolio</h3>
                    <small>Dashboard</small>
                </div>
            </div>

            <p class="menu-label">MAIN MENU</p>

            <nav class="navigation">

                <button class="nav-link active" data-page="home">
                    <i data-lucide="house"></i>
                    <span>Home</span>
                </button>

                <button class="nav-link" data-page="about">
                    <i data-lucide="user-round"></i>
                    <span>About</span>
                </button>

                <button class="nav-link" data-page="skills">
                    <i data-lucide="layers"></i>
                    <span>Skills</span>
                </button>

                <button class="nav-link" data-page="projects">
                    <i data-lucide="folder-open"></i>
                    <span>Projects</span>
                </button>

                <button class="nav-link" data-page="contact">
                    <i data-lucide="mail"></i>
                    <span>Contact</span>
                </button>

            </nav>

            <div class="sidebar-profile">
                <div class="avatar">AD</div>

                <div class="brand-text">
                    <strong>Alfredson Dizon</strong>
                    <small>Portfolio Owner</small>
                </div>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <!-- TOPBAR -->
            <header class="topbar">

                <div class="topbar-left">
                    <button class="menu-btn" id="menuBtn"
                        aria-label="Toggle sidebar">
                        <i data-lucide="panel-left"></i>
                    </button>

                    <span class="breadcrumb">
                        Dashboard / <strong id="pageTitle">Home</strong>
                    </span>
                </div>

                <div class="profile-menu">
                    <button class="profile-trigger" id="profileTrigger"
                        type="button" aria-haspopup="menu"
                        aria-expanded="false">
                        <span class="avatar">AD</span>
                    </button>

                    <div class="profile-dropdown" id="profileDropdown"
                        role="menu" aria-hidden="true">
                        <button type="button" class="dropdown-item" data-page="profile" role="menuitem">
                            <i data-lucide="circle-user-round"></i>
                            <span>Profile</span>
                        </button>

                        <button type="button" class="dropdown-item" data-page="about" role="menuitem">
                            <i data-lucide="user-round"></i>
                            <span>About</span>
                        </button>

                        <form action="logout.php" method="POST">
                            <button type="submit" class="dropdown-item" role="menuitem">
                                <i data-lucide="log-out"></i>
                                <span>Log out</span>
                            </button>
                        </form>
                    </div>
                </div>

            </header>

            <div class="content">

                <!-- HOME -->
                <section class="page active" id="home">

                    <div class="page-header">
                        <div class="eyebrow">DASHBOARD</div>
                        <h1>Home</h1>
                        <p>Welcome to your portfolio dashboard.</p>
                    </div>

                    <!-- WELCOME BANNER -->
                    <div class="welcome-banner">

                        <div>
                            <div class="eyebrow">PORTFOLIO OVERVIEW</div>

                            <h2>Welcome to your dashboard.</h2>

                            <p>
                                Explore your profile, skills, projects,
                                and contact information in one place.
                            </p>
                        </div>

                        <div class="banner-logo">AD.</div>

                    </div>

                    <!-- STATISTICS -->
                    <div class="stats-grid">

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i data-lucide="mail"></i>
                            </div>
                            <p>Contacts</p>
                            <h2>01</h2>
                            <small>People who have contacted you</small>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i data-lucide="layers"></i>
                            </div>
                            <p>Skills</p>
                            <h2>05</h2>
                            <small>Technical skills</small>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon">
                                <i data-lucide="folder-open"></i>
                            </div>
                            <p>Projects</p>
                            <h2>03</h2>
                            <small>Sample projects</small>
                        </div>

                    </div>

                    <!-- ADMIN ACTIVITY -->
                    <div class="panel">

                        <div class="panel-header">
                            <h3>Recent Admin Activity</h3>
                            <p>Latest actions performed in the admin dashboard.</p>
                        </div>

                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Activity</th>
                                        <th>Details</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Signed in</strong></td>
                                        <td>Alfredson Dizon accessed the dashboard</td>
                                        <td><span class="status-badge">Success</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Profile viewed</strong></td>
                                        <td>Administrator profile information was opened</td>
                                        <td><span class="status-badge">Viewed</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Projects reviewed</strong></td>
                                        <td>Portfolio project list was checked</td>
                                        <td><span class="status-badge">Viewed</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Website opened</strong></td>
                                        <td>Public portfolio homepage was visited</td>
                                        <td><span class="status-badge">Success</span></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Contact</strong></td>
                                        <td>Contact information section was reviewed</td>
                                        <td><span class="status-badge">Viewed</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>

                <!-- PROFILE -->
                <section class="page" id="profile">

                    <div class="page-header">
                        <div class="eyebrow">ACCOUNT</div>
                        <h1>Profile</h1>
                        <p>Manage your portfolio administrator profile.</p>
                    </div>

                    <div class="panel">
                        <h3>Alfredson Dizon</h3>
                        <p class="description">
                            Portfolio Owner
                        </p>
                    </div>

                </section>

                <!-- ABOUT -->
                <section class="page" id="about">

                    <div class="page-header">
                        <div class="eyebrow">PORTFOLIO</div>
                        <h1>About Me</h1>
                        <p>Professional background and introduction.</p>
                    </div>

                    <div class="panel">
                        <h3>Alfredson Dizon</h3>

                        <p class="description">
                            An Information Technology graduate and aspiring
                            web developer passionate about creating modern,
                            responsive, and user-friendly websites.
                        </p>
                    </div>

                </section>

                <!-- SKILLS -->
                <section class="page" id="skills">

                    <div class="page-header">
                        <div class="eyebrow">PORTFOLIO</div>
                        <h1>Skills</h1>
                        <p>My technical knowledge and technologies.</p>
                    </div>

                    <div class="panel">

                        <h3>Technical Skills</h3>

                        <div class="skill-list">
                            <div class="skill">HTML</div>
                            <div class="skill">CSS</div>
                            <div class="skill">JavaScript</div>
                            <div class="skill">PHP</div>
                            <div class="skill">MySQL</div>
                        </div>

                    </div>

                </section>

                <!-- PROJECTS -->
                <section class="page" id="projects">

                    <div class="page-header">
                        <div class="eyebrow">PORTFOLIO</div>
                        <h1>Projects</h1>
                        <p>Explore my development projects.</p>
                    </div>

                    <div class="project-grid">

                        <div class="panel">
                            <i data-lucide="folder-open"></i>
                            <h3>Portfolio Website</h3>
                            <p class="description">
                                Personal developer portfolio.
                            </p>
                        </div>

                        <div class="panel">
                            <i data-lucide="folder-open"></i>
                            <h3>FloodWatch</h3>
                            <p class="description">
                                Flood monitoring system.
                            </p>
                        </div>

                        <div class="panel">
                            <i data-lucide="folder-open"></i>
                            <h3>Login System</h3>
                            <p class="description">
                                Admin and student authentication system.
                            </p>
                        </div>

                    </div>

                </section>

                <!-- CONTACT -->
                <section class="page" id="contact">

                    <div class="page-header">
                        <div class="eyebrow">PORTFOLIO</div>
                        <h1>Contact</h1>
                        <p>Get in touch with me.</p>
                    </div>

                    <div class="panel">
                        <h3>Contact Information</h3>
                        <p class="description">
                            Add your email and social media links here.
                        </p>
                    </div>

                </section>

            </div>

        </main>

    </div>

    <script src="../assets/js/dashboard.js"></script>
    <script src="../assets/js/script.js"></script>

</body>

</html>