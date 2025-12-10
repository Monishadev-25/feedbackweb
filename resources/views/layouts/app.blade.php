<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f8fa;
    }
    .sidebar {
      height: 100vh;
      width: 60px;
      background-color: #111827;
      position: fixed;
      top: 0;
      left: 0;
      transition: all 0.3s ease;
      overflow-x: hidden;
      z-index: 1000;
    }
    .dashboardname{
      padding-left:60px;
    }
    .sidebar:hover {
      width: 200px;
    }
    .sidebar .nav-link {
      color: #fff;
      white-space: nowrap;
      transition: all 0.2s ease;
    }
    .sidebar .nav-link i {
      width: 30px;
      text-align: center;
    }
    .sidebar .nav-link span {
      opacity: 0;
      transition: opacity 0.2s ease;
    }
    .sidebar:hover .nav-link span {
      opacity: 1;
    }
    .content {
      margin-left: 60px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }
    .sidebar:hover ~ .content {
      margin-left: 200px;
    }
    .cardd{
      border: none;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      background-color:white;
    }
    /* MOBILE STYLES */
    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        width: 200px;
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .sidebar:hover {
        width: 200px;
      }
      .content {
        margin-left: 0 !important;
      }
      .menu-toggle {
        display: inline-block;
        font-size: 24px;
        color: #000;
        background: none;
        border: none;
      }

      .overlay {
        display: none;
        position: fixed;
        z-index: 999;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        top: 0;
        left: 0;
      }

      .overlay.show {
        display: block;
      }
    }

    .menu-toggle {
      display: none;
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: inline-block;
      }
      .sidebar .nav-link span {
        opacity: 1;
        transition: opacity 0.2s ease;
      }
    }
    
    .badge-count {
        position: absolute;
        top: -6px;
        right: -6px;
        background: red;
        color: white;
        font-size: 10px;
        padding: 0px 4px;
        border-radius: 50%;
    }

    .notification-dropdown {
        position: absolute;
        top: 30px;
        right: 0;
        width: 320px;
        max-height: 400px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 1000;
        overflow: hidden;
    }

    .notification-header {
        padding: 10px;
        font-weight: bold;
        border-bottom: 1px solid #eee;
        background: #f8f9fa;
    }

    .notification-body {
        max-height: 340px;
        overflow-y: auto;
    }

    .notification-item {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f1f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notification-item.unread {
        background: #f9f9ff;
    }

    .notification-item.read {
        background: #ffffff;
        color: #999;
    }


  </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="topbar d-flex align-items-center justify-content-between bg-light border-bottom px-3 py-2">
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <h5 class="m-0 dashboardname">My Dashboard</h5> 

        <!-- Notification Bell -->
        <div class="notification-wrapper" style="position: relative;">
            <i class="fa-solid fa-bell" id="customBell" style="cursor: pointer;"></i>

            @if(auth()->user()->unreadNotifications->count())
                <span class="badge-count">
                    {{ auth()->user()->unreadNotifications->count() }}
                </span>
            @endif

            <!-- Dropdown Panel -->
            <div class="notification-dropdown" id="notificationDropdown" style="display: none;">
                <div class="notification-header">Notifications</div>

                <div class="notification-body">
                    @forelse(auth()->user()->notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isRead = $notification->read_at !== null;
                        @endphp
                        <div class="notification-item {{ $isRead ? 'read' : 'unread' }}">
                            <div>
                                <strong>{{ $data['username'] }}</strong> got
                                <strong>{{ $data['rating'] }} star{{ $data['rating'] > 1 ? 's' : '' }}</strong>
                            </div>
                            <a href="#" class="mark-as-read" data-id="{{ $notification->id }}">
                                <i class="fa-solid fa-eye{{ $isRead ? '-slash' : '' }}"></i>
                            </a>
                        </div>
                    @empty
                        <div class="notification-item text-muted">No notifications</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column justify-content-between" id="sidebar" style="height: 100vh;">
        <nav class="nav flex-column mt-4">
          @auth
            @if(Auth::user()->role === 'admin')
              <a href="{{ url('/dashboard') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                  <i class="fas fa-home"></i>
                  <span class="ms-2">Dashboard</span>
              </a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ url('/feedbackList') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-comment-dots"></i>
                    <span class="ms-2">Feedback</span>
                </a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ url('/agents') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-user"></i>
                    <span class="ms-2">Agents</span>
                </a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ url('/settings') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-cog"></i>
                    <span class="ms-2">Settings</span>
                </a>
            @endif

            @if(Auth::user()->role === 'admin')
                <a href="{{ url('/verify-domain') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-cog"></i>
                    <span class="ms-2">Verification</span>
                </a>
            @endif

            @if(Auth::user()->role === 'agent')
                <a href="{{ url('/agent/dashboard') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-home"></i>
                    <span class="ms-2">Dashboard</span>
                </a>
            @endif

            @if(Auth::user()->role === 'agent')
                <a href="{{ url('/agent/feedback') }}" class="nav-link px-3 py-2" onclick="closeSidebarOnMobile()">
                    <i class="fas fa-comment-dots"></i>
                    <span class="ms-2">Feedback</span>
                </a>
            @endif
          @endauth
        </nav>

        <!-- Logout Link -->
        <div class="py-3 bg-danger">
            <a class="nav-link px-3 py-2" data-bs-toggle="modal" data-bs-target="#logoutModal" onclick="closeSidebarOnMobile()">
                <i class="fas fa-sign-out-alt"></i>
                <span class="ms-2">Logout</span>
            </a>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form id="logoutForm" method="POST" action="{{ url('/logout') }}">
          @csrf
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Are you sure you want to logout?
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-danger">Logout</button>
            </div>
          </div>
        </form>
      </div>
    </div>


    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay" onclick="closeSidebarOnMobile()"></div>

    <!-- Main Content -->
    <div class="content" id="mainContent">
        @yield('content')
    </div>

    <script>
      function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
      }

      function closeSidebarOnMobile() {
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.remove('show');
            document.getElementById('overlay').classList.remove('show');
        }
      }
    </script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bell = document.getElementById('customBell');
        const dropdown = document.getElementById('notificationDropdown');

        bell.addEventListener('click', function () {
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });

        document.addEventListener('click', function (e) {
            if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });

        const baseUrl = "{{ url('/') }}";

        document.querySelectorAll('.mark-as-read').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const id = this.dataset.id;
                fetch(`${baseUrl}/notifications/mark-as-read/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(() => {
                    this.closest('.notification-item').classList.remove('unread');
                    this.closest('.notification-item').classList.add('read');
                    this.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
                });
            });
        });
    });
</script>
  <!-- Success message fade out -->
   <script>
    document.addEventListener('DOMContentLoaded', function() {
      const alert = document.getElementById('success-alert');
      if(alert){
        setTimeout(() => {
          alert.classList.add('fade');
          setTimeout(() => alert.remove(), 500);
        },3000)
      }
    })
   </script>
</body>
</html>
