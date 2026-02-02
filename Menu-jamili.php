<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

if (isset($_POST["logout"])) {
  header("Location: logout.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des Stagiaires</title>
  <link href="assets/styles.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
  <style>
    /* Layout Specific Styles */
    body {
      overflow: hidden; /* Prevent body scroll, let sidebar/content scroll if needed */
      display: flex;
      height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      width: 260px;
      background-color: #FFFFFF;
      border-right: 1px solid var(--border-color);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
      transition: margin-left 0.3s ease;
      z-index: 1000;
    }

    .sidebar-header {
      padding: 1.5rem;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .brand-logo {
      font-weight: 700;
      font-size: 1.1rem;
      color: var(--text-primary);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .brand-logo i {
        color: var(--primary);
        font-size: 1.4rem;
    }

    .sidebar-nav {
      padding: 1.5rem 1rem;
      flex: 1;
      overflow-y: auto;
    }

    .nav-label {
      font-size: 0.75rem;
      text-transform: uppercase;
      color: var(--text-secondary);
      font-weight: 600;
      margin-bottom: 0.75rem;
      margin-top: 1.5rem;
      padding-left: 0.75rem;
    }

    .nav-label:first-child {
      margin-top: 0;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0.75rem 1rem;
      color: var(--text-secondary);
      border-radius: var(--radius-sm);
      font-weight: 500;
      text-decoration: none;
      transition: all 0.2s ease;
      margin-bottom: 2px;
    }

    .nav-link:hover {
      background-color: #F9FAFB;
      color: var(--primary);
    }

    .nav-link.active {
      background-color: #F3F4F6;
      color: var(--primary);
      font-weight: 600;
    }

    .nav-link i {
      font-size: 1.1rem;
    }

    .sidebar-footer {
      padding: 1rem;
      border-top: 1px solid var(--border-color);
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0.5rem;
      border-radius: var(--radius-sm);
    }

    .user-info small {
      color: var(--text-secondary);
    }

    /* Main Content */
    .main-content {
      flex: 1;
      background-color: var(--bg-body);
      display: flex;
      flex-direction: column;
      position: relative;
      overflow: hidden;
    }

    .top-bar {
      height: 60px;
      background: white;
      border-bottom: 1px solid var(--border-color);
      display: none; /* Hidden on desktop */
      align-items: center;
      padding: 0 1rem;
    }

    iframe {
      width: 100%;
      height: 100%;
      border: none;
      background-color: transparent;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
      .sidebar {
        position: absolute;
        height: 100%;
        margin-left: -260px;
        box-shadow: 4px 0 10px rgba(0,0,0,0.1);
      }

      .sidebar.open {
        margin-left: 0;
      }

      .top-bar {
        display: flex;
        justify-content: space-between;
      }

      .overlay {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 999;
      }

      .overlay.active {
        display: block;
      }
    }
  </style>
</head>
<body>

  <!-- Mobile Overlay -->
  <div class="overlay" id="overlay"></div>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="brand-logo">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>ManageIntern</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-label">Main Menu</div>
      
      <a href="admin.php" class="nav-link">
        <i class="bi bi-person-circle"></i>
        <span>Profile</span>
      </a>

      <a href="index1.php" class="nav-link">
        <i class="bi bi-people"></i>
        <span>Stagiaires</span>
      </a>

      <a href="statistique.php" class="nav-link">
        <i class="bi bi-graph-up"></i>
        <span>Statistiques</span>
      </a>

      <div class="nav-label">Gestion</div>

      <a href="posts.php" class="nav-link">
        <i class="bi bi-postcard"></i>
        <span>Posts</span>
      </a>

      <a href="historique.php" class="nav-link">
        <i class="bi bi-clock-history"></i>
        <span>Historique</span>
      </a>

      <a href="weather.php" class="nav-link">
        <i class="bi bi-cloud-sun"></i>
        <span>Météo</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <form method="post" style="width: 100%;">
        <button name="logout" class="btn-danger-custom w-100 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="main-content">
    <div class="top-bar">
      <button class="btn-outline-custom" id="sidebarToggle">
        <i class="bi bi-list"></i>
      </button>
      <span class="fw-bold">Menu</span>
    </div>
    
    <iframe id="content-iframe" name="content-iframe"></iframe>
  </main>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const iframe = document.getElementById("content-iframe");
      const savedPage = sessionStorage.getItem("iframeSource");
      const defaultPage = "admin.php";
      
      // Load saved page or default
      iframe.src = savedPage ? savedPage : defaultPage;

      // Navigation Logic
      const links = document.querySelectorAll(".nav-link");
      
      function setActiveLink(targetUrl) {
          links.forEach(link => {
              link.classList.remove('active');
              if (link.getAttribute('href') === targetUrl) {
                  link.classList.add('active');
              }
          });
      }

      links.forEach(link => {
        link.addEventListener("click", function (event) {
          event.preventDefault();
          const targetPage = this.getAttribute("href");
          iframe.src = targetPage;
          sessionStorage.setItem("iframeSource", targetPage);
          setActiveLink(targetPage);
          
          // Close mobile sidebar on click
          if (window.innerWidth <= 768) {
              closeSidebar();
          }
        });
      });

      // Set active link on load
      const currentUrl = savedPage ? savedPage : defaultPage;
      setActiveLink(currentUrl);

      // Mobile Toggle Logic
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('overlay');
      const toggleBtn = document.getElementById('sidebarToggle');

      function openSidebar() {
          sidebar.classList.add('open');
          overlay.classList.add('active');
      }

      function closeSidebar() {
          sidebar.classList.remove('open');
          overlay.classList.remove('active');
      }

      toggleBtn.addEventListener('click', openSidebar);
      overlay.addEventListener('click', closeSidebar);
    });
  </script>
</body>
</html>