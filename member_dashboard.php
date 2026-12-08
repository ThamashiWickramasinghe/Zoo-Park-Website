
<?php
require_once "member_auth.php";

/* Dashboard statistics */

$totalEvents = $conn->query(
    "SELECT COUNT(*) AS total FROM zoo_events
     WHERE event_status='Published'"
)->fetch_assoc()["total"];

$totalEducation = $conn->query(
    "SELECT COUNT(*) AS total FROM educational_data
     WHERE status='Published'"
)->fetch_assoc()["total"];

$totalConservation = $conn->query(
    "SELECT COUNT(*) AS total FROM conservation_data
     WHERE status='Published'"
)->fetch_assoc()["total"];

/* Recent events */

$recentEvents = $conn->query(
    "SELECT event_id, event_title, event_date,
            event_time, event_location
     FROM zoo_events
     WHERE event_status='Published'
     ORDER BY event_date ASC, event_time ASC
     LIMIT 3"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Member Dashboard | Zoo Parc</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="member.css">
</head>

<body>

<div class="member-layout">

<?php include "member_sidebar.php"; ?>

<main class="member-main">

    <header class="member-topbar">
        <div>
            <p class="member-top-label">ZOO PARC MEMBER PORTAL</p>
            <h1>My Dashboard</h1>
        </div>

        <a href="profile.php" class="member-top-profile">
            <div class="top-avatar">
                <i class="fas fa-user"></i>
            </div>
            <span><?= e($member["name"]) ?></span>
        </a>
    </header>


    <!-- WELCOME -->

    <section id="overview">

        <div class="member-welcome">
            <div>
                <span>WELCOME TO ZOO PARC</span>

                <h2>Hello, <?= e($member["name"]) ?>!</h2>

                <p>
                    Discover wildlife, explore educational programmes
                    and stay connected with our conservation activities.
                </p>

                <a href="zoo_events.php" class="welcome-button">
                    Explore Events
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <i class="fas fa-paw welcome-paw"></i>
        </div>


        <!-- STATISTICS -->

        <div class="member-stats">

            <article class="member-stat-card">
                <div class="member-stat-icon green">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <p>Membership</p>
                    <h3>Active</h3>
                    <small>Registered member</small>
                </div>
            </article>

            <article class="member-stat-card">
                <div class="member-stat-icon gold">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div>
                    <p>Zoo Events</p>
                    <h3><?= (int)$totalEvents ?></h3>
                    <small>Published events</small>
                </div>
            </article>

            <article class="member-stat-card">
                <div class="member-stat-icon blue">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <p>Education</p>
                    <h3><?= (int)$totalEducation ?></h3>
                    <small>Learning programmes</small>
                </div>
            </article>

            <article class="member-stat-card">
                <div class="member-stat-icon orange">
                    <i class="fas fa-leaf"></i>
                </div>
                <div>
                    <p>Conservation</p>
                    <h3><?= (int)$totalConservation ?></h3>
                    <small>Published projects</small>
                </div>
            </article>

        </div>

    </section>


    <!-- QUICK LINKS -->

    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>EXPLORE ZOO PARC</span>
                <h2>Discover More</h2>
                <p>Explore our activities and wildlife programmes.</p>
            </div>
        </div>

        <div class="member-card-grid">

            <a href="zoo_events.php" class="member-content-card">
                <div class="content-card-icon event-icon">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div class="content-card-body">
                    <h3>Zoo Events</h3>
                    <p>Discover upcoming activities, special events and zoo experiences.</p>
                    <span class="member-link">
                        Explore Events <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="education.php" class="member-content-card">
                <div class="content-card-icon education-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="content-card-body">
                    <h3>Educational Programmes</h3>
                    <p>Learn about animals, wildlife and the natural environment.</p>
                    <span class="member-link">
                        Explore Programmes <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="conservation.php" class="member-content-card">
                <div class="content-card-icon conservation-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="content-card-body">
                    <h3>Conservation</h3>
                    <p>Discover wildlife protection projects and environmental activities.</p>
                    <span class="member-link">
                        Explore Projects <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

            <a href="profile.php" class="member-content-card">
                <div class="content-card-icon education-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="content-card-body">
                    <h3>My Profile</h3>
                    <p>View your registered personal and membership information.</p>
                    <span class="member-link">
                        View Profile <i class="fas fa-arrow-right"></i>
                    </span>
                </div>
            </a>

        </div>

    </section>


    <!-- RECENT EVENTS -->

    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>STAY UPDATED</span>
                <h2>Upcoming Events</h2>
                <p>Recently published Zoo Parc events.</p>
            </div>

            <a href="zoo_events.php" class="member-view-all">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="table-container">
            <table class="member-table">

                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Location</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($recentEvents->num_rows > 0): ?>

                    <?php while ($event = $recentEvents->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?= e($event["event_title"]) ?></strong>
                        </td>

                        <td>
                            <?= e(date("d M Y", strtotime($event["event_date"]))) ?>
                        </td>

                        <td><?= e($event["event_location"]) ?></td>
                    </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="empty">
                            No upcoming events available.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>


    <footer class="member-footer">
        <div class="footer-brand">Zoo<span>Parc</span></div>
        <p>Discover. Learn. Protect.</p>
        <small>© 2026 Zoo Parc Conservation Society. All rights reserved.</small>
    </footer>

</main>
</div>

</body>
</html>
