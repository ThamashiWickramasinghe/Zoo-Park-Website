
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<aside class="member-sidebar">

    <a href="member_dashboard.php" class="member-brand">
        Zoo<span>Parc</span>
    </a>

    <p class="member-sidebar-label">MEMBER PORTAL</p>

    <nav class="member-nav">

        <a href="member_dashboard.php"
           class="<?= $currentPage === 'member_dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i>
            Dashboard
        </a>

        <a href="profile.php"
           class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user"></i>
            My Profile
        </a>

        <a href="zoo_events.php"
           class="<?= $currentPage === 'zoo_events.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-days"></i>
            Zoo Events
        </a>

        <a href="education.php"
           class="<?= $currentPage === 'education.php' ? 'active' : '' ?>">
            <i class="fas fa-graduation-cap"></i>
            Educational Programmes
        </a>

        <a href="conservation.php"
           class="<?= $currentPage === 'conservation.php' ? 'active' : '' ?>">
            <i class="fas fa-leaf"></i>
            Conservation
        </a>

    </nav>

    <div class="member-sidebar-bottom">

        <div class="member-mini-profile">

            <div class="member-avatar">
                <i class="fas fa-user"></i>
            </div>

            <div>
                <strong><?= e($member["name"]) ?></strong>
                <small>Zoo Parc Member</small>
            </div>

        </div>

        <a href="logout.php" class="member-logout">
            <i class="fas fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

</aside>
