
<?php
require_once "member_auth.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Zoo Parc</title>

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
            <p class="member-top-label">PERSONAL INFORMATION</p>
            <h1>My Profile</h1>
        </div>
    </header>

    <section class="member-section">

        <div class="member-section-heading">
            <div>
                <span>MEMBER ACCOUNT</span>
                <h2>My Membership Details</h2>
                <p>View your registered Zoo Parc account information.</p>
            </div>
            <span class="member-status">
                <i class="fas fa-circle-check"></i> Active Member
            </span>
        </div>

        <div class="profile-card">

            <div class="profile-card-heading">

                <div class="profile-large-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <div>
                    <h3><?= e($member["name"]) ?></h3>
                    <p>Zoo Parc Registered Member</p>
                    <small>
                        Member ID:
                        ZP-<?= str_pad((string)$member["id"], 4, "0", STR_PAD_LEFT) ?>
                    </small>
                </div>

            </div>

            <div class="profile-information">

                <div class="profile-info-item">
                    <i class="fas fa-user"></i>
                    <div>
                        <small>Full Name</small>
                        <strong><?= e($member["name"]) ?></strong>
                    </div>
                </div>

                <div class="profile-info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <small>Email Address</small>
                        <strong><?= e($member["user_email"]) ?></strong>
                    </div>
                </div>

                <div class="profile-info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <small>Phone Number</small>
                        <strong><?= e($member["phonenumber"]) ?></strong>
                    </div>
                </div>

                <div class="profile-info-item">
                    <i class="fas fa-location-dot"></i>
                    <div>
                        <small>Address</small>
                        <strong><?= e($member["address"]) ?></strong>
                    </div>
                </div>

            </div>

            <p class="profile-note">
                <i class="fas fa-circle-info"></i>
                To change your registered details, please contact Zoo Parc administration.
            </p>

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
