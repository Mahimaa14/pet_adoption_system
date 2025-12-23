<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Navbar with Profile Dropdown</title>
  <style>
    /* Navbar styles */
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9f9f9;
    }

    .navbar {
      background: #ff6f61;
      padding: 15px 30px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      position: sticky;
      top: 0;
      user-select: none;
    }

    .navbar .logo {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 1.2px;
    }

    .navbar ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 28px;
      align-items: center;
    }

    .navbar ul li a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      font-size: 15px;
      padding: 8px 0;
      position: relative;
      transition: color 0.3s ease;
    }

    .navbar ul li a:hover,
    .navbar ul li a:focus {
      color: #ffe6e1;
      outline: none;
    }

    /* Profile menu styles */
    .profile-menu {
      position: relative;
    }

    .profile-menu button {
      background: transparent;
      border: none;
      color: white;
      font-weight: 600;
      cursor: pointer;
      padding: 8px 10px;
      font-size: 15px;
    }

    .profile-menu button:focus {
      outline: 2px solid #ffe6e1;
      outline-offset: 2px;
    }

    ul.dropdown {
      list-style: none;
      margin: 0;
      padding: 0;
      position: absolute;
      top: 40px;
      right: 0;
      background: white;
      border: 1px solid #ddd;
      border-radius: 6px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      display: none;
      min-width: 160px;
      z-index: 1000;
    }

    .profile-menu.show ul.dropdown {
      display: block;
    }

    ul.dropdown li a {
      display: block;
      padding: 10px 16px;
      color: #333;
      text-decoration: none;
      font-weight: 500;
    }

    ul.dropdown li a:hover,
    ul.dropdown li a:focus {
      background-color: #ff6f61;
      color: white;
      outline: none;
    }
  </style>
</head>
<body>

  <nav class="navbar" role="navigation" aria-label="Main navigation">
    <div class="logo">PawHaven</div>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="available_pets.php">Available Pets</a></li>
      <li><a href="accessories.php">Accessories</a></li>
      <li><a href="my_adopted_pets.php" >My Adopted Pets</a></li>
      <li><a href="contact.php">Contact</a></li>


      <!-- Profile dropdown menu -->
      <li class="profile-menu">
        <button id="profileBtn" aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdown">
          My Profile ▼
        </button>
        <ul class="dropdown" id="profileDropdown" aria-label="Profile options">
          <li><a href="change_password.php">Change Password</a></li>
          <li><a href="change_email.php">Change Email</a></li>
          <li><a href="change_username.php">Change Username</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
    </ul>
  </nav>

  <script>
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = profileBtn.parentElement;

    profileBtn.addEventListener('click', () => {
      profileMenu.classList.toggle('show');
      const expanded = profileBtn.getAttribute('aria-expanded') === 'true';
      profileBtn.setAttribute('aria-expanded', !expanded);
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!profileMenu.contains(e.target)) {
        profileMenu.classList.remove('show');
        profileBtn.setAttribute('aria-expanded', 'false');
      }
    });
  </script>

</body>
</html>
