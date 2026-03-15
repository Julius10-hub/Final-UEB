<?php
// Shared public-site navbar. Included from pages in /frontend.
$active = basename($_SERVER['PHP_SELF'] ?? '');
function nav_active($file, $active) {
    return $file === $active ? ' active' : '';
}
?>

<header>
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNav">
        <div class="container-fluid">
         <a class="navbar-brand has-img-logo" href="index.php" style="display:flex; align-items:center; gap:10px; padding:0; margin:0; text-decoration:none;">
    <img src="gallery/UEB-Logo.png" alt="Uganda Education Bridge Logo" style="height:55px; width:auto; display:block; object-fit:contain; border:none; background:none; box-shadow:none;">
    <span style="font-size:24px; font-weight:700; color:#ffffff; font-family:Arial, sans-serif; line-height:1;">EduBridge</span>
</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('index.php', $active); ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('about.php', $active); ?>" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('schools.php', $active); ?>" href="schools.php">Schools</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('activities.php', $active); ?>" href="activities.php">Activities</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('bursaries.php', $active); ?>" href="bursaries.php">Bursaries</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('agents.php', $active); ?>" href="agents.php">Agents</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('market.php', $active); ?>" href="market.php">Market</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('e-library.php', $active); ?>" href="e-library.php">E-Library</a></li>
                    <li class="nav-item"><a class="nav-link<?php echo nav_active('contact.php', $active); ?>" href="contact.php">Contact</a></li>
                    <li class="nav-item">
                <div class="navbar-auth" id="navbarAuth">
                    <a href="auth/login.php" class="btn btn-primary" style="display:inline-flex; align-items:center; gap:8px;">
                              🔒 <span>Admin</span>
              </a>
</div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
