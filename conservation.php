
<?php
require_once "member_auth.php";

$projects = $conn->query(
    "SELECT * FROM conservation_data
     WHERE status='Published'
     ORDER BY created_at DESC"
);

$totalProjects = $projects->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Conservation | Zoo Parc</title>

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
            <p class="member-top-label">WILDLIFE AND ENVIRONMENT</p>
            <h1>Conservation Projects</h1>
        </div>

        <a href="profile.php" class="member-top-profile">
            <div class="top-avatar"><i class="fas fa-user"></i></div>
            <span><?= e($member["name"]) ?></span>
        </a>
    </header>


    <div class="member-welcome">
        <div>
            <span>PROTECTING OUR NATURAL WORLD</span>
            <h2>Wildlife Conservation</h2>
            <p>
                Discover the conservation activities and projects
                that help protect wildlife and our natural environment.
            </p>
        </div>

        <i class="fas fa-leaf welcome-paw"></i>
    </div>


    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>CONSERVATION UPDATES</span>
                <h2>Published Projects</h2>
                <p>Explore wildlife protection projects from Zoo Parc.</p>
            </div>

            <span class="member-count">
                <?= (int)$totalProjects ?> Projects
            </span>
        </div>


        <div class="member-card-grid">

            <?php if ($totalProjects > 0): ?>

                <?php while ($project = $projects->fetch_assoc()): ?>

                <article class="member-content-card">

                    <?php if (!empty($project["image"])): ?>

                        <img
                            src="images/<?= e(basename($project["image"])) ?>"
                            alt="<?= e($project["title"]) ?>"
                            class="programme-image"
                            loading="lazy"
                            onerror="this.style.display='none'"
                        >

                    <?php else: ?>

                        <div class="content-card-icon conservation-icon">
                            <i class="fas fa-leaf"></i>
                        </div>

                    <?php endif; ?>


                    <div class="content-card-body">

                        <span class="content-category">CONSERVATION PROJECT</span>

                        <h3><?= e($project["title"]) ?></h3>

                        <p><?= nl2br(e($project["description"])) ?></p>

                        <div class="content-details">

                            <span>
                                <i class="fas fa-location-dot"></i>
                                <?= e($project["location"]) ?>
                            </span>

                            <span>
                                <i class="fas fa-calendar"></i>
                                <?= e(date("d F Y", strtotime($project["created_at"]))) ?>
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
                    <i class="fas fa-seedling"></i>
                    <h3>No conservation projects available</h3>
                    <p>New conservation updates will appear here.</p>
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
