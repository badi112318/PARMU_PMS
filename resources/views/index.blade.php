<!doctype html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <link rel="icon" type="image/png" href="{{ asset('images/pnp-logo.png') }}">

  <title>PMS</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="color-scheme" content="light dark" />
  <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
  <meta name="title" content="AdminLTE v4 | Dashboard" />
  <meta name="author" content="ColorlibHQ" />
  <meta name="description"
    content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance." />
  <meta name="keywords"
    content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq admin dashboard, accessible admin panel, WCAG compliant" />
  <meta name="supported-color-schemes" content="light dark" />
  <link rel="preload" href="{{ asset('adminlte/dist/css/adminlte.css') }}" as="style" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" media="print"
    onload="this.media='all'" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    crossorigin="anonymous" />
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
    integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
    integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />

  <style>
    /* profile image style used in modal */
    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    .profile-img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 150%;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }
    /* Lighter background */
    .modal-backdrop.show {
        background-color: rgba(255, 255, 255, 0); /* fully transparent */
        backdrop-filter: blur(5px); /* adjust the blur amount */
        -webkit-backdrop-filter: blur(5px); /* for Safari */
    }

    /* Fully transparent */
    .modal-backdrop.show {
        background-color: transparent;
    }
    .app-sidebar {
    background-color: #0b1e39 !important; /* dark blue */
    position: relative;
    }

    /* Optional: make text and icons white for contrast */
    .app-sidebar .nav-link,
    .app-sidebar .nav-header,
    .app-sidebar .brand-text {
      color: #ffffff !important;
    }

    /* Optional: hover effect */
    .app-sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    /* Brand logo visibility */
    .app-sidebar .brand-image {
      background-color: transparent;
    }
    
    



     .app-sidebar {
    background-color: #0b1e39 !important; /* dark blue */
    display: flex;
    flex-direction: column;
    height: 100vh;
    }

    .sidebar-wrapper {
      flex: 1;
      overflow-y: auto;
    }


    .sidebar-footer img {
      width: 180px;
      opacity: 0.9;
    }

    /* Text and icon colors */
    .app-sidebar .nav-link,
    .app-sidebar .nav-header,
    .app-sidebar .brand-text {
      color: #ffffff !important;
    }

    .app-sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }
    .sidebar-footer {
      margin-top: auto;  /* pushes it to the bottom */
      padding: 120px 0 20px 0; /* top and bottom space */
    }
  </style>
</head>
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">

            <!-- Navbar Search -->
            <li class="nav-item">
              <a class="nav-link" href="#" id="navbar-search-toggle">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <li class="nav-item navbar-search-block" style="display:none; position:relative;">
              <div class="input-group">
                <input type="text" id="navbar-search-input" class="form-control" placeholder="Search Alphalist & Personnel...">
                <button class="btn btn-default" type="button" id="navbar-search-close">
                  <i class="bi bi-x-lg"></i>
                </button>
              </div>
              <div id="search-results" class="list-group position-absolute mt-1" style="z-index:1000; width:400px;"></div>
            </li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ Auth::user()->profile_picture
                ? asset('storage/' . Auth::user()->profile_picture)
                : asset('adminlte/assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow" alt="User Image"
                  style="width: 40px; height: 40px; object-fit: cover;" />
                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li>
                  <div class="dropdown-divider"></div>
                </li>
                <li class="d-flex justify-content-between px-3 py-2">
                  <!-- open profile modal instead of navigating -->
                  <button type="button" class="btn btn-default btn-flat" data-bs-toggle="modal" data-bs-target="#profileModal">
                      Profile
                  </button>
                  <a href="{{ route('logout') }}" class="btn btn-default btn-flat">Logout</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./index.html" class="brand-link">
            <img src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">PMS</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation"
              data-accordion="false" id="navigation">
              <!-- Dashboard (lahat ng roles) -->
              <li class="nav-item menu-open">
                <a href="{{ route('index') }}" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              
              <!-- DOCUMENTATIONS (lahat ng roles) -->
              <li class="nav-header">DOCUMENTATIONS</li>
              
              <li class="nav-item">
                <a href="{{ route('alphalist.index') }}" class="nav-link">
                  <i class="nav-icon bi bi-question-circle-fill"></i>
                  <p>Alphalist Records</p>
                </a>
              </li>
              
              <li class="nav-item">
                <a href="{{ route('personnel.index') }}" class="nav-link">
                  <i class="nav-icon bi bi-people-fill"></i>
                  <p>Personnel Records</p>
                </a>
              </li>
              
              <!-- Super Admin lang -->
              @if(strtolower(Auth::user()->role) === 'super admin')
                <li class="nav-header">MANAGEMENT</li>

                <li class="nav-item">
                  <a href="{{ route('sessions.index') }}" class="nav-link">
                    <i class="nav-icon bi bi-clock-history"></i>
                    <p>Sessions</p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="{{ route('users.index') }}" class="nav-link">
                    <i class="nav-icon bi bi-person-check-fill"></i>
                    <p>User Management</p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="{{ route('history.index') }}" class="nav-link">
                    <i class="nav-icon bi bi-clock-history"></i>
                    <p>History</p>
                  </a>
                </li>
                      <!-- ✅ Sidebar Logo at the Very Bottom -->
                      <div class="sidebar-footer text-center mt-auto">
                        <img src="{{ asset('images/sidebar_logo.png') }}" alt="Sidebar Logo">
                      </div>
              @endif
            </ul>
          </nav>
        </div>
            
      </aside>
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">Dashboard</h3>
              </div>
              <div class="col-sm-6"></div>
            </div>
          </div>
        </div>
      
        <div class="app-content">
          <div class="container-fluid">
            <div class="row">
              <!-- AUTHORIZED STRENGTH -->
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3>{{ $authorizedStrength }}</h3>
                    <p>AUTHORIZED STRENGTH</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path
                      d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z">
                    </path>
                  </svg>
                  <a href="#" class="small-box-footer link-light">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
      
              <!-- TOTAL STRENGTH -->
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3>{{ $totalStrength }}</h3>
                    <p>TOTAL STRENGTH</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                  </svg>
                  <a href="#" class="small-box-footer link-light">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
      
              <!-- GAINS -->
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3>{{ $gains }}</h3>
                    <p>GAINS</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21V3m9 9l-9-9-9 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                  </svg>
                  <a href="#" class="small-box-footer link-dark">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
      
              <!-- LOSSES -->
              <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3>{{ $losses }}</h3>
                    <p>LOSSES</p>
                  </div>
                  <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3v18m9-9l-9 9-9-9" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                  </svg>
                  <a href="#" class="small-box-footer link-light">More info <i class="bi bi-link-45deg"></i></a>
                </div>
              </div>
            </div>
      
            <div class="row">
              <!-- Left side: Chart -->
              <div class="col-lg-12 connectedSortable">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Sample Chart</h3>
                  </div>
                  <div class="card-body">
                    <div id="revenue-chart"></div>
                  </div>
                </div>
              </div>
              
            </div>

            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- ===========================
         PROFILE MODAL (placed before closing body)
         =========================== -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title"><i class="bi bi-person-circle"></i> My Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <!-- show success message inside modal if present -->
            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            @endif

            <!-- show validation errors summary (optional) -->
            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('profile.update', Auth::user()->id) }}" method="POST" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="text-center mb-4">
                @if(Auth::user()->profile_picture)
                  <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" 
                      class="profile-img mb-2 rounded-circle shadow" 
                      alt="Profile Picture" 
                      style="width: 120px; height: 120px; object-fit: cover;">
                @else
                  <img src="{{ asset('adminlte/assets/img/user2-160x160.jpg') }}" 
                      class="profile-img mb-2 rounded-circle shadow" 
                      alt="Default Image" 
                      style="width: 120px; height: 120px; object-fit: cover;">
                @endif

                <div class="mt-2">
                  <input type="file" name="profile_picture" class="form-control w-50 mx-auto" accept="image/*">
                  @error('profile_picture') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
              </div>

              <div class="mb-3">
                <label for="name" class="form-label fw-bold">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3">
                <label for="gender" class="form-label fw-bold">Gender</label>
                <select name="gender" id="gender" class="form-select" required>
                  <option value="" disabled>Select Gender</option>
                  <option value="Male" {{ old('gender', Auth::user()->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                  <option value="Female" {{ old('gender', Auth::user()->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
                @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3">
                <label for="dob" class="form-label fw-bold">Date of Birth</label>
                <input type="date" name="dob" id="dob" class="form-control" value="{{ old('dob', Auth::user()->dob) }}" required>
                @error('dob') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label fw-bold">Password (leave blank if unchanged)</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="New Password">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-bold">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm Password">
              </div>

              <div class="text-end">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save"></i> Save Changes
                </button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
    <!-- JQuery (needed for AJAX) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }

        // If there are validation errors or controller set a flag, open profile modal automatically
        @if($errors->any() || session('open_profile_modal'))
          var profileModalEl = document.getElementById('profileModal');
          var modal = new bootstrap.Modal(profileModalEl);
          modal.show();
        @endif
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" crossorigin="anonymous"></script>
    <script>
      new Sortable(document.querySelector('.connectedSortable'), {
        group: 'shared',
        handle: '.card-header',
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
      integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
      integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
    
    <script>
      const pstatusData = @json($pstatusData);

        const categories = Object.keys(pstatusData);   // ['Active','Retired','On training','Suspended']
        const values = Object.values(pstatusData);     // [count1, count2, count3, count4]

        const status_chart_options = {
          series: [
            { name: 'Active', data: [values[0], values[1], null, null] },
            { name: 'Retired', data: [null, values[1], values[2], null] },
            { name: 'On training', data: [null, null, values[2], values[3]] },
            { name: 'Suspended', data: [null, null, values[3], values[3]] },
          ],
          chart: {
            height: 300,
            type: 'area',
            toolbar: { show: false },
          },
          colors: ['#28a745', '#dc3545', '#fd7e14', '#8B4513'], // green, red, orange, brown
          dataLabels: { enabled: true },
          stroke: {
            curve: 'smooth',
            width: 3
          },
          xaxis: { categories: categories },
          markers: {
            size: 5
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return val + " personnel";
              }
            }
          }
        };

        const status_chart = new ApexCharts(
          document.querySelector('#revenue-chart'),
          status_chart_options,
        );
        status_chart.render();
    </script>
    <script>
      $(document).ready(function () {
        const toggleBtn = document.getElementById('navbar-search-toggle');
        const searchBlock = document.querySelector('.navbar-search-block');
        const closeBtn = document.getElementById('navbar-search-close');
        const searchInput = document.getElementById('navbar-search-input');
        const resultsContainer = $('#search-results');

        toggleBtn.addEventListener('click', function (e) {
          e.preventDefault();
          searchBlock.style.display = 'flex';
          searchInput.focus();
        });

        closeBtn.addEventListener('click', function () {
          searchBlock.style.display = 'none';
          resultsContainer.html('');
          searchInput.value = '';
        });

        $('#navbar-search-input').on('keyup', function () {
          let query = $(this).val();
          if (query.length > 0) {
            $.ajax({
              url: "{{ route('search') }}",
              type: "GET",
              data: { query: query },
              success: function (data) {
                resultsContainer.html('');
                if (data.length > 0) {
                  data.forEach(function (item) {
                    const resultItem = `
                      <a href="${item.url}" class="list-group-item list-group-item-action">
                        <strong>${item.type}</strong>: ${item.display}
                      </a>`;
                    resultsContainer.append(resultItem);
                  });
                } else {
                  resultsContainer.html('<div class="list-group-item text-muted">No results found</div>');
                }
              },
              error: function () {
                resultsContainer.html('<div class="list-group-item text-danger">Error searching</div>');
              }
            });
          } else {
            resultsContainer.html('');
          }
        });
      });
    </script>

  </body>
</html>
