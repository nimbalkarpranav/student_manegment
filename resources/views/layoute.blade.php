<!DOCTYPE html>
<html lang="en">
  <head>
@viteReactRefresh
@vite('resources/js/app.jsx')

    @stack('styles')
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ['Public Sans:300,400,500,600,700'] },
        custom: {
          families: ['Font Awesome 5 Solid', 'Font Awesome 5 Regular', 'Font Awesome 5 Brands', 'simple-line-icons'],
          urls: ['{{ asset('assets/css/fonts.min.css') }}']
        },
        active: function () {
          sessionStorage.fonts = true;
        }
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.min.css') }}" />

    <style>
      html, body {
        height: 100%;
        overflow-x: hidden;
      }
      .main-panel {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
      }
      .content {
        flex-grow: 1;
        overflow-y: auto;
        padding: 20px;
      }
    </style>

  </head>
  <body>
    <div id="app" >

    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <div class="logo-header" data-background-color="dark">
            <a href="/dashboard" class="logo">
              {{-- <img src="{{ asset('assets/img/kaiadmin/logo_light.svg') }}" alt="navbar brand" class="navbar-brand" height="20" /> --}}
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
              <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
            <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
          </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item active"><a href="/admin/dashboard"><i class="fas fa-home"></i><p>Dashboard</p></a></li>
              <li class="nav-section"><span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span><h4 class="text-section">Components</h4></li>
<li class="nav-item">
    <a href="/student" class="nav-link">
        <i class="fas fa-users"></i>
        <p>Students</p>
    </a>
</li>
<li class="nav-item">
    <a href="/subject" class="nav-link">
        <i class="fas fa-heart"></i>
        <p>Subjects</p>
    </a>
</li>
<li class="nav-item">
    <a href="/corse" class="nav-link">
        <i class="fas fa-bookmark"></i>
        <p>Corses</p>
    </a>
</li>
<li class="nav-item">
    <a href="/indrelmenet" class="nav-link">
        <i class="fas fa-book"></i>
        <p>Enrollment </p>
    </a>
</li>
<li class="nav-item">
    <a href="/admin/exams" class="nav-link">
        <i class="fas fa-book"></i>
        <p>Exam  </p>
    </a>
</li>
<li class="nav-item">
    <a href="/admin/orders" class="nav-link">
        <i class="fas fa-book"></i>
        <p>Order</p>
    </a>
</li>



            </ul>
          </div>
        </div>
      </div>

      <div class="main-panel">
        <!-- Header -->
        <div class="main-header">
          <div class="main-header-logo">
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
<p class="text-muted">{{ Auth::user()->img }}</p>              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
              </div>
              <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
            </div>
          </div>

          <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
              <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <button type="submit" class="btn btn-search pe-1"><i class="fa fa-search search-icon"></i></button>
                  </div>
                  <input type="text" placeholder="Search ..." class="form-control" />
                </div>
              </nav>

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li class="nav-item topbar-user dropdown hidden-caret">
                                     <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#">
          <div class="list-group-item d-flex justify-content-between align-items-center">

    @if(Auth::user()->img)
        <img src="{{ asset('storage/' . Auth::user()->img) }}"
             alt="Profile"
             class="rounded-circle"
             width="40" height="40">
    @else
        <span>No Image</span>
    @endif
</div>
                                        <span class="profile-username"><span class="op-7"> {{ Auth::user()->user_name }} </span>
                                    </a>

                   <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
<div class="user-box">
    <div class="avatar-lg">

         @if(Auth::user()->img)
        <img src="{{ asset('storage/' . Auth::user()->img) }}"
             alt="Profile"
             class="rounded-circle"
             width="40" height="40">
    @else
        <span>No Image</span>
    @endif
    </div>
    <div class="u-text">
         <h4>{{ Auth::user()->name }}</h4>
                  <h4>{{ Auth::user()->user_name }}</h4>

          {{-- <a href="/profile" class="btn btn-xs btn-secondary btn-sm">View Profile</a> --}}
    </div>
</div>

                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/profile">My Profile</a>

                        <a class="dropdown-item" href="/login">Logout</a>
                        @if(Auth::check())
    {{-- <a href="{{ route('leads.index') }}">Leads</a>
    <a href="{{ route('customers.index') }}">Customers</a>
    <form action="{{ route('logout') }}" method="POST">@csrf <button>Logout</button></form>
@else
    <a href="{{ route('login') }}">Login</a> --}}
@endif

                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
        </div>
        <!-- End Header -->

        <!-- Content Area -->

          <div class="page-inner">
            @yield('content1')
          </div>
        </div>

        <!-- Footer -->
            <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item"><a class="nav-link" href="http://www.themekita.com">ThemeKita</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Help</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Licenses</a></li>
              </ul>
            </nav>
            <div class="copyright">
              2024, made with <i class="fa fa-heart heart text-danger"></i> by <a href="http://www.themekita.com">ThemeKita</a>
            </div>
            <div>Distributed by <a target="_blank" href="https://themewagon.com/">ThemeWagon</a>.</div>
          </div>
        </footer>
      </div>
    </div>
    </div>
    <!-- JS Files -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script> --}}
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>
    <script src="{{ asset('assets/js/setting-demo.js') }}"></script>
    <script src="{{ asset('assets/js/demo.js') }}"></script>
  </body>
</html>
