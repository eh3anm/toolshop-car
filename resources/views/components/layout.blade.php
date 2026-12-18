<!doctype html>
<html lang="fa" dir="rtl" data-theme="dark" data-bs-theme="dark">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>لوازم یدکی شمسی</title>

    <!-- Bootstrap 5 (RTL) -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
      rel="stylesheet" crossorigin="anonymous"
    />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@200..900&display=swap" rel="stylesheet" />

    <!-- Icons (Font Awesome 5 - already used in views) -->
    <script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" crossorigin="anonymous"></script>

    <!-- Existing project styles + new shop theme overrides -->
    <link rel="stylesheet" href="{{ asset('main.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}" />
  </head>

  <body>
    <div class="shop-shell">
      <header class="header-bar mb-3" data-header>
        <nav class="navbar navbar-expand-lg navbar-dark shop-navbar">
          <div class="container">
            <a class="navbar-brand nastaliq shop-brand" href="/">
              <span>لوازم یدکی شمسی</span>
            </a>

            <button
              class="navbar-toggler"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#navbarSsam"
              aria-controls="navbarSsam"
              aria-expanded="false"
              aria-label="Toggle navigation"
            >
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSsam">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                  <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="/"><i class="fas fa-home me-2 nav-ico"></i>داشبورد</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ request()->is('all-productions*') ? 'active' : '' }}" href="/all-productions"><i class="fas fa-box-open me-2 nav-ico"></i>محصولات</a>
                  </li>
                @endauth
              </ul>

              @auth
                <form class="d-flex align-items-center gap-2 ms-auto" action="/search-user-input/result" method="GET" role="search">
                  <input
                    class="form-control form-control-sm shop-search form-input"
                    type="search"
                    name="term"
                    placeholder="جست‌وجو در محصولات..."
                    value="{{ request('term') }}"
                    aria-label="Search"
                  />
                  <button class="btn btn-sm btn-glass" type="submit" title="جست و جو" data-bs-toggle="tooltip">
                    <i class="fas fa-search" aria-hidden="true"></i>
                  </button>
                </form>

                <div class="d-flex align-items-center gap-2 ms-2">
                  @php
                    $isBanned = \App\Models\Ban::where('user_id', Auth::user()->id)->exists();
                  @endphp

                  @if (Auth::user()->customer)
                    <form action="/shopping-cart" method="GET" class="d-inline">
                      <button
                        {{ $isBanned ? 'disabled' : '' }}
                        class="btn btn-sm btn-glass position-relative"
                        type="submit"
                        title="سبد خرید"
                        data-bs-toggle="tooltip"
                        style="margin-left: 15px"
                      >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-bag" viewBox="0 0 16 16">
                          <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
                        </svg>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="z-index: 2;">
                          {{ count(Auth::user()->customer->orders) }}
                        </span>
                      </button>
                    </form>
                  @endif

                  <div class="dropdown">
                    <button class="btn btn-sm btn-glass dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      @if((bool)Auth::user()->profile)
                        <img class="profile-image" alt="avatar" src="{{ auth()->user()->avatar_url }}" />
                      @else
                        <i class="fas fa-user"></i>
                      @endif
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shop-dropdown">
                      <li class="px-3 py-2">
                        <div class="small text-muted">ورود کرده‌اید به‌عنوان</div>
                        <div class="fw-bold">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                      </li>
                      <li><hr class="dropdown-divider" /></li>

                      @if(Auth::user()->profile)
                        <li><a class="dropdown-item" href="/single-profile/user/{{ Auth::user()->id }}">پروفایل</a></li>
                      @else
                        <li><a class="dropdown-item" href="/complete-profile-user/{{ Auth::user()->id }}">کامل کردن پروفایل</a></li>
                      @endif

                      @if(Auth::user()->role == "admin")
                        @if(!(Auth::user()->admin))
                          <li><a class="dropdown-item" href="/become-admin/{{ Auth::user()->id }}">اطلاعات ادمین</a></li>
                        @else
                          <li><span class="dropdown-item-text"><strong>ادمین:</strong> {{ Auth::user()->first_name }}</span></li>
                        @endif
                      @endif

                      <li><hr class="dropdown-divider" /></li>
                      <li>
                        <form action="/logout" method="POST">
                          @csrf
                          <button class="dropdown-item text-danger d-flex align-items-center" type="submit">
                            <i class="fas fa-sign-out-alt me-2"></i>
                            خروج از حساب
                          </button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </div>
              @else
                <!-- Guest: keep header clean; auth lives on the landing page -->
                <div class="ms-auto d-flex align-items-center gap-2">

                  <a class="btn btn-sm btn-glass btn-ripple" href="/#auth" data-scroll-to="auth" title="ورود یا ثبت‌نام">
                    <i class="fas fa-user-circle ms-1"></i>
                    ورود / ثبت‌نام
                  </a>
                </div>
              @endauth
            </div>
          </div>
        </nav>
      </header>

      <!-- Flash messages -->
      <div class="container">
        @if(session()->has('success'))
          <div class="alert alert-success shop-card js-auto-dismiss" role="alert">
            {{ session('success') }}
          </div>
        @endif

        @if(session()->has('error'))
          <div class="alert alert-danger shop-card js-auto-dismiss" role="alert">
            {{ session('error') }}
          </div>
        @endif
      </div>

      <main class="shop-surface py-3 py-md-4">
        {{ $slot }}
      </main>

      <footer class="shop-footer mt-4">
        <div class="container">
          <div class="shop-divider mb-4"></div>

          <div class="row g-4 align-items-start">
            <div class="col-md-5">
              <div class="d-flex align-items-center gap-2 mb-2">
                <div class="fw-bold">لوازم یدکی شمسی</div>
              </div>
              <div class="small text-muted">
                تجربه‌ی خرید آنلاین بدون دردسر حضوری در 24 ساعت شبانه روز.
              </div>
            </div>

            <div class="col-md-3">
              <div class="fw-semibold mb-2">لینک‌های سریع</div>
              <div class="vstack gap-2 small">
                <a class="footer-link" href="/">خانه</a>
                <a class="footer-link" href="/all-productions">محصولات</a>
              </div>
            </div>

            <div class="col-md-4">
              <div class="fw-semibold mb-2">میانبرها</div>
              <div class="d-flex flex-wrap gap-2">
                <a class="chip-link" href="/search">
                    <i class="fas fa-search ms-1"></i>
                    جست‌وجو
                </a>
                <a class="chip-link" href="/shopping-cart">
                  <i class="fas fa-shopping-cart ms-1"></i>
                  سبد خرید
                </a>
                <a class="chip-link" href="/all-productions">
                  <i class="fas fa-th-large ms-1"></i>
                  لیست محصولات
                </a>
              </div>
            </div>
          </div>

          <div class="shop-divider my-4"></div>

          <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div class="small">© {{ date('Y/m/d') }} - لوازم یدکی شمسی</div>
            <div class="small text-muted"></div>
          </div>
        </div>
      </footer>
    </div>


    <!-- Back to top -->
    <button type="button" class="to-top btn btn-glass btn-ripple" id="toTop" aria-label="بازگشت به بالا">
      <i class="fas fa-arrow-up"></i>
    </button>

<!-- Bootstrap 5 Bundle (Popper included) -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"
    ></script>

    <!-- Shop helpers -->
    <script src="{{ asset('js/shop.js') }}"></script>
  </body>
</html>
