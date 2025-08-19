<?php
$activePage = isset($activePage) ? strtolower($activePage) : '';
?>

<header>
	<div>
		<img src="images/Logo.png" alt="Logo" style="max-height: 80px;">
	</div>
	<nav>
		<a href="index.php" <?php if ($activePage === 'home') echo 'class="active"'; ?>>Home</a>
		<a href="report.php" <?php if ($activePage === 'report') echo 'class="active"'; ?>>Report Issue</a>
		<a href="guides.php" <?php if ($activePage === 'guides') echo 'class="active"'; ?>>Guides</a>
		<a href="candidates.php" <?php if ($activePage === 'candidates') echo 'class="active"'; ?>>Candidates</a>
		<a href="Login.php">Log Out</a>
	</nav>
</header>

