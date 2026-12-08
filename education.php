
<?php
require_once "member_auth.php";

$programmes = $conn->query(
    "SELECT * FROM educational_data
     WHERE status='Published'
     ORDER BY id DESC"
);

$totalProgrammes = $programmes->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Educational Programmes | Zoo Parc</title>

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
            <p class="member-top-label">WILDLIFE LEARNING</p>
            <h1>Educational Programmes</h1>
        </div>

        <a href="profile.php" class="member-top-profile">
            <div class="top-avatar"><i class="fas fa-user"></i></div>
            <span><?= e($member["name"]) ?></span>
        </a>
    </header>


    <div class="member-welcome">
        <div>
            <span>DISCOVER THE WORLD OF WILDLIFE</span>
            <h2>Learn About Nature</h2>
            <p>
                Explore educational information about animals,
                biodiversity and the natural environment.
            </p>
        </div>

        <i class="fas fa-graduation-cap welcome-paw"></i>
    </div>


    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>LEARNING RESOURCES</span>
                <h2>Available Programmes</h2>
                <p>Explore educational information published by Zoo Parc.</p>
            </div>

            <span class="member-count">
                <?= (int)$totalProgrammes ?> Programmes
            </span>
        </div>


        <div class="member-card-grid">

            <?php if ($totalProgrammes > 0): ?>

                <?php while ($programme = $programmes->fetch_assoc()): ?>

                <article class="member-content-card">

                    <?php if (!empty($programme["image"])): ?>

                        <img
                            src="images/<?= e(basename($programme["image"])) ?>"
                            alt="<?= e($programme["topic"]) ?>"
                            class="programme-image"
                            loading="lazy"
                            onerror="this.style.display='none'"
                        >

                    <?php else: ?>

                        <div class="content-card-icon education-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>

                    <?php endif; ?>


                    <div class="content-card-body">

                        <span class="content-category">EDUCATIONAL PROGRAMME</span>

                        <h3><?= e($programme["topic"]) ?></h3>

                        <p><?= nl2br(e($programme["about"])) ?></p>

                        <div class="content-details">
                            <span>
                                <i class="fas fa-user-pen"></i>
                                Author: <?= e($programme["author"]) ?>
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
                    <i class="fas fa-book-open"></i>
                    <h3>No educational programmes available</h3>
                    <p>New educational resources will appear here.</p>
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
