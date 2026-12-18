<!doctype html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>لوازم یدکی شمسی | فروشگاه آنلاین قطعات خودرو</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
      rel="stylesheet"
      crossorigin="anonymous"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <script defer src="https://use.fontawesome.com/releases/v5.15.4/js/all.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="{{ asset('css/shop.css') }}" />
  </head>

  <body>
    <div class="shop-shell">
      <header class="header-bar" data-header>
        <nav class="navbar navbar-expand-lg navbar-dark shop-navbar">
          <div class="container">
            <a class="navbar-brand shop-brand" href="/">
              <span class="brand-mark"><i class="fas fa-cogs"></i></span>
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
              <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                @auth
                  <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="/">
                      <i class="fas fa-home ms-1"></i>داشبورد
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ request()->is('all-productions*') ? 'active' : '' }}" href="/all-productions">
                      <i class="fas fa-box-open ms-1"></i>کاتالوگ قطعات
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link {{ request()->is('search*') ? 'active' : '' }}" href="/search">
                      <i class="fas fa-search ms-1"></i>جست‌وجوی پیشرفته
                    </a>
                  </li>
                @endauth
              </ul>

              @auth
                <form class="d-flex align-items-center gap-2 ms-auto" action="/search-user-input/result" method="GET" role="search">
                  <input
                    class="form-control form-control-sm shop-search"
                    type="search"
                    name="term"
                    placeholder="جست‌وجوی قطعه یا خودرو..."
                    value="{{ request('term') }}"
                    aria-label="Search"
                  />
                  <button class="btn btn-sm btn-glass" type="submit" title="جست‌وجو">
                    <i class="fas fa-search" aria-hidden="true"></i>
                  </button>
                </form>

                <div class="d-flex align-items-center gap-2 me-2">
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
                      >
                        <i class="fas fa-shopping-bag"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                          {{ count(Auth::user()->customer->orders) }}
                        </span>
                      </button>
                    </form>
                  @endif

                  <div class="dropdown">
                    <button class="btn btn-sm btn-glass dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      @if((bool)Auth::user()->profile)
                        <img class="profile-image" alt="avatar" src="{{ auth()->user()->avatar_url }}" />
                      @else
                        <i class="fas fa-user"></i>
                      @endif
                      <span class="d-none d-lg-inline small">{{ Auth::user()->first_name }}</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shop-dropdown">
                      <li class="px-3 py-2">
                        <div class="small text-muted">ورود کرده‌اید به‌عنوان</div>
                        <div class="fw-bold">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                      </li>
                      <li><hr class="dropdown-divider" /></li>

                      @if(Auth::user()->profile)
                        <li><a class="dropdown-item" href="/single-profile/user/{{ Auth::user()->id }}">پروفایل کاربری</a></li>
                      @else
                        <li><a class="dropdown-item" href="/complete-profile-user/{{ Auth::user()->id }}">تکمیل پروفایل</a></li>
                      @endif

                      @if(Auth::user()->role == "admin")
                        @if(!(Auth::user()->admin))
                          <li><a class="dropdown-item" href="/become-admin/{{ Auth::user()->id }}">تکمیل اطلاعات ادمین</a></li>
                        @else
                          <li><span class="dropdown-item-text small"><strong>مدیر فروشگاه:</strong> {{ Auth::user()->first_name }}</span></li>
                        @endif
                      @endif

                      <li><hr class="dropdown-divider" /></li>
                      <li>
                        <form action="/logout" method="POST">
                          @csrf
                          <button class="dropdown-item text-danger d-flex align-items-center gap-2" type="submit">
                            <i class="fas fa-sign-out-alt"></i>
                            خروج از حساب
                          </button>
                        </form>
                      </li>
                    </ul>
                  </div>
                </div>
              @else
                <div class="ms-auto d-flex align-items-center gap-2">
                  <a class="btn btn-sm btn-crimson" href="/#auth">
                    <i class="fas fa-user-circle ms-1"></i>
                    ورود / ثبت‌نام
                  </a>
                </div>
              @endauth
            </div>
          </div>
        </nav>
      </header>

      <div class="container mt-3">
        @if(session()->has('success'))
          <div class="alert alert-success border-0 shadow-sm rounded-4" role="alert">
            {{ session('success') }}
          </div>
        @endif

        @if(session()->has('error'))
          <div class="alert alert-danger border-0 shadow-sm rounded-4" role="alert">
            {{ session('error') }}
          </div>
        @endif
      </div>

      <main class="shop-surface">
        {{ $slot }}
      </main>

      <footer class="shop-footer mt-5">
        <div class="container">
          <div class="row g-4 align-items-start">
            <div class="col-md-5">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="brand-mark" style="width:32px;height:32px;font-size:14px;"><i class="fas fa-cogs"></i></span>
                <div class="fw-bold text-white">لوازم یدکی شمسی</div>
              </div>
              <div class="small text-muted">
                فروشگاه تخصصی آنلاین قطعات یدکی خودرو با ضمانت اصالت، ارسال سریع و پشتیبانی ۲۴ ساعته.
              </div>
            </div>

            <div class="col-md-3">
              <div class="fw-semibold text-white mb-2">لینک‌های سریع</div>
              <div class="vstack gap-2 small">
                <a class="footer-link" href="/">صفحه اصلی</a>
                <a class="footer-link" href="/all-productions">کاتالوگ محصولات</a>
                <a class="footer-link" href="/search">جست‌وجوی پیشرفته</a>
              </div>
            </div>

            <div class="col-md-4">
              <div class="fw-semibold text-white mb-2">دسترسی مستقیم</div>
              <div class="d-flex flex-wrap gap-2">
                <a class="chip-link" href="/search"><i class="fas fa-search"></i>جست‌وجو</a>
                <a class="chip-link" href="/shopping-cart"><i class="fas fa-shopping-cart"></i>سبد خرید</a>
                <a class="chip-link" href="/all-productions"><i class="fas fa-th-large"></i>همه قطعات</a>
              </div>
            </div>
          </div>

          <hr style="border-color: rgba(255,255,255,0.12);" class="my-4" />
          <div class="small text-muted text-center">© {{ date('Y') }} لوازم یدکی شمسی — توسعه‌یافته با Laravel 12</div>
        </div>
      </footer>
    </div>

    <button type="button" class="to-top btn btn-glass" id="toTop" aria-label="بازگشت به بالا">
      <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/shop.js') }}"></script>
  </body>
</html>
