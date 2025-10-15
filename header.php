<?php
session_start();
?>

<!-- Tailwind CDN + Optional Custom CSS -->
<link rel="stylesheet" href="style.css">
<script src="https://cdn.tailwindcss.com"></script>

<header class="bg-white shadow-md relative h-16 flex items-center justify-between px-6">

  <!-- Left Side: Menu Button -->
  <div class="flex items-center">
    <button id="menuToggle" class="text-2xl text-green-700 hover:text-green-900 mr-4">
      ☰
    </button>
    <!-- Logo / Title -->
    <h1 class="text-2xl font-extrabold text-money-pattern">HERA PHERI BANK</h1>
  </div>

  <!-- Right Side: User Area -->
  <div class="relative">
    <?php if (isset($_SESSION['user'])): ?>
      <!-- Profile Image Icon -->
      <button id="profileBtn" class="w-10 h-10 rounded-full bg-green-200 flex items-center justify-center text-green-900 text-xl focus:outline-none">
        👤
      </button>

      <!-- Dropdown -->
      <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
        <a href="profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Edit Profile</a>
        <a href="help.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Help</a>
        <a href="report.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Report</a>
        <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-semibold">Logout</a>
      </div>

    <?php else: ?>
      <!-- Sign In / Register -->
      <a href="login.php" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800 transition mr-2">Sign In</a>
      <a href="register.php" class="bg-red-200 text-green-900 px-4 py-2 rounded hover:bg-green-300 transition">Register</a>
    <?php endif; ?>
  </div>
</header>

<script>
  // Toggle profile dropdown
  const profileBtn = document.getElementById('profileBtn');
  const profileDropdown = document.getElementById('profileDropdown');

  if (profileBtn) {
    profileBtn.addEventListener('click', () => {
      profileDropdown.classList.toggle('hidden');
    });

    // Hide dropdown on outside click
    document.addEventListener('click', (e) => {
      if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
        profileDropdown.classList.add('hidden');
      }
    });
  }
</script>

<style>
.text-money-pattern {
  font-weight: 800;
  font-size: 1.5rem;
  background-image: repeating-linear-gradient(
    45deg,
    #22c55e, #22c55e 5px,
    #16a34a 5px, #16a34a 10px
  ),
  repeating-linear-gradient(
    0deg,
    transparent 0,
    transparent 2px,
    #4ade80 2px,
    #4ade80 4px
  );
  color: transparent;
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  letter-spacing: 0.05em;
}
</style>
