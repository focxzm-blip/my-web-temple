<!-- ✅ Beautiful Temple-style Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-lg sticky-top" style="background: linear-gradient(135deg, #8B4513 0%, #6f4e37 50%, #5a3828 100%); backdrop-filter: blur(10px);">
  <div class="container">
    <!-- Brand Logo -->
    <a class="navbar-brand fw-bold d-flex align-items-center animate__animated animate__fadeInLeft" href="list_temple.php" style="transition: all 0.3s ease;">
      <div class="logo-container me-3" style="position: relative;">
        <div class="logo-bg"></div>
        <img src="uploads/tammajak.png" alt="logo" class="img-fluid logo-img" style="height: 45px; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.3)); transition: all 0.3s ease;"> 
      </div>
      <div class="brand-text">
        <span style="background: linear-gradient(135deg, #DAA520, #FFD700); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.4rem; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">
          ຂໍ້ມູນວັດລາວ
        </span>
        <small class="d-block" style="color: #F5E6A3; font-size: 0.7rem; margin-top: -5px;">Temple Information System</small>
      </div>
    </a>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent" aria-controls="navContent" aria-expanded="false" aria-label="Toggle navigation" style="padding: 8px 12px; background: rgba(218, 165, 32, 0.2); border-radius: 10px;">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navigation Menu -->
    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav ms-auto">
        <!-- Home -->
        <li class="nav-item mx-2">
          <a class="nav-link text-light px-4 py-2 nav-link-custom <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>" href="admin_dashboard.php">
            <i class="fas fa-home me-2"></i>
            <span>ໜ້າຫຼັກ</span>
          </a>
        </li>

        <!-- Temple Data -->
        <li class="nav-item mx-2">
          <a class="nav-link text-light px-4 py-2 nav-link-custom <?= basename($_SERVER['PHP_SELF']) == 'list_temple.php' ? 'active' : '' ?>" href="list_temple.php">
            <i class="fas fa-university me-2"></i>
            <span>ຂໍ້ມູນວັດ</span>
          </a>
        </li>

        <!-- Add Temple -->
        <li class="nav-item mx-2">
          <a class="nav-link text-light px-4 py-2 nav-link-custom <?= basename($_SERVER['PHP_SELF']) == 'add_temple.php' ? 'active' : '' ?>" href="add_temple.php">
            <i class="fas fa-plus-circle me-2"></i>
            <span>ເພີ່ມວັດໃໝ່</span>
          </a>
        </li>

      
      </ul>
    </div>
  </div>
</nav>

<style>
/* Logo Animation */
.logo-container {
  position: relative;
  overflow: hidden;
  border-radius: 50%;
}

.logo-bg {
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: conic-gradient(from 0deg, #DAA520, #FFD700, #FFA500, #DAA520);
  animation: rotate 3s linear infinite;
  opacity: 0.3;
  z-index: -1;
}

.navbar-brand:hover .logo-img {
  transform: scale(1.1) rotate(5deg);
  filter: drop-shadow(0 4px 12px rgba(218, 165, 32, 0.6));
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Navigation Links */
.nav-link-custom {
  border-radius: 25px !important;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
  position: relative;
  overflow: hidden;
  font-weight: 500;
  margin: 0 2px;
}

.nav-link-custom::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.nav-link-custom:hover::before {
  left: 100%;
}

.nav-link-custom:hover {
  background: rgba(218, 165, 32, 0.2) !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(218, 165, 32, 0.3);
  color: #FFD700 !important;
}

.nav-link-custom.active {
  background: linear-gradient(135deg, #DAA520, #B8860B) !important;
  color: white !important;
  font-weight: 600;
  box-shadow: 0 3px 10px rgba(218, 165, 32, 0.4);
}

.nav-link-custom.active::after {
  content: '';
  position: absolute;
  bottom: -5px;
  left: 50%;
  transform: translateX(-50%);
  width: 0;
  height: 0;
  border-left: 8px solid transparent;
  border-right: 8px solid transparent;
  border-top: 5px solid #B8860B;
}

/* Dropdown Styling */
.dropdown-menu {
  border: 1px solid rgba(218, 165, 32, 0.2);
  box-shadow: 0 10px 40px rgba(0,0,0,0.15);
  animation: slideDown 0.3s ease-out;
}

.dropdown-item:hover {
  background: linear-gradient(135deg, rgba(218, 165, 32, 0.1), rgba(255, 215, 0, 0.1));
  color: #8B4513 !important;
  transform: translateX(5px);
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Mobile Responsive */
@media (max-width: 991px) {
  .navbar-nav {
    background: rgba(139, 69, 19, 0.95);
    border-radius: 15px;
    padding: 15px;
    margin-top: 15px;
    backdrop-filter: blur(10px);
  }
  
  .nav-link-custom {
    margin: 5px 0;
    text-align: center;
  }
  
  .brand-text span {
    font-size: 1.2rem !important;
  }
}

/* Navbar Shadow Animation */
.navbar {
  transition: all 0.3s ease;
}

.navbar.scrolled {
  background: linear-gradient(135deg, rgba(139, 69, 19, 0.95) 0%, rgba(111, 78, 55, 0.95) 50%, rgba(90, 56, 40, 0.95) 100%) !important;
  backdrop-filter: blur(15px);
  box-shadow: 0 8px 32px rgba(0,0,0,0.3);
}

/* Floating Action Style for Mobile Toggle */
.navbar-toggler:focus {
  box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.5);
}

.navbar-toggler:hover {
  background: rgba(218, 165, 32, 0.3);
  transform: scale(1.05);
}
</style>

<!-- Navbar Scroll Effect -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const navbar = document.querySelector('.navbar');
  
  window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // Add active class based on current page
  const currentPage = window.location.pathname.split('/').pop();
  const navLinks = document.querySelectorAll('.nav-link-custom');
  
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) {
      link.classList.add('active');
    }
  });
});
</script>
<!-- <main class="flex-fill main-content container py-4">  -->