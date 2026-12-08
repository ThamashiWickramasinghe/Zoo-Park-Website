
<?php
require_once "member_auth.php";

$events = $conn->query(
    "SELECT * FROM zoo_events
     WHERE event_status='Published'
     ORDER BY event_date ASC, event_time ASC"
);

$totalEvents = $events->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Zoo Events | Zoo Parc</title>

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
            <p class="member-top-label">EXPLORE ZOO PARC</p>
            <h1>Zoo Events</h1>
        </div>

        <a href="profile.php" class="member-top-profile">
            <div class="top-avatar"><i class="fas fa-user"></i></div>
            <span><?= e($member["name"]) ?></span>
        </a>
    </header>


    <div class="member-welcome">
        <div>
            <span>EXPERIENCE SOMETHING SPECIAL</span>
            <h2>Discover Zoo Parc Events</h2>
            <p>
                Explore exciting activities, wildlife experiences
                and special events organised by Zoo Parc.
            </p>
        </div>
        <i class="fas fa-calendar-days welcome-paw"></i>
    </div>


    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>EVENT INFORMATION</span>
                <h2>Published Events</h2>
                <p>Explore all available Zoo Parc events.</p>
            </div>

            <span class="member-count">
                <?= (int)$totalEvents ?> Events
            </span>
        </div>


        <div class="member-card-grid">

            <?php if ($totalEvents > 0): ?>

                <?php while ($event = $events->fetch_assoc()): ?>

                <article class="member-content-card">

                    <div class="content-card-icon event-icon">
                        <i class="fas fa-calendar-days"></i>
                    </div>

                    <div class="content-card-body">

                        <span class="content-category">ZOO EVENT</span>

                        <h3><?= e($event["event_title"]) ?></h3>

                        <p><?= nl2br(e($event["event_description"])) ?></p>

                        <div class="content-details">

                            <span>
                                <i class="fas fa-calendar"></i>
                                <?= e(date("d F Y", strtotime($event["event_date"]))) ?>
                            </span>

                            <span>
                                <i class="fas fa-clock"></i>
                                <?= e(date("h:i A", strtotime($event["event_time"]))) ?>
                            </span>

                            <span>
                                <i class="fas fa-location-dot"></i>
                                <?= e($event["event_location"]) ?>
                            </span>

                        </div>

                        <span class="published-label">
                            <i class="fas fa-circle-check"></i>
                            Published
                        </span>

                    </div>

                </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="member-empty">
                    <i class="fas fa-calendar-xmark"></i>
                    <h3>No events available</h3>
                    <p>Please check again later for upcoming Zoo Parc events.</p>
                </div>

            <?php endif; ?>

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
