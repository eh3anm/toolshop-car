<x-layout>
  <section class="shop-hero">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="hero-eyebrow">تأمین مستقیم قطعات اصلی خودروهای داخلی و وارداتی</div>
          <h1 class="hero-title">قطعه دقیق خودرو،<br>با ضمانت اصالت و ارسال سریع</h1>
          <p class="hero-subtitle mb-4">
            لنت ترمز، کیت کلاچ، شمع موتور، فیلترها و قطعات جلوبندی از برندهای معتبر بوش، والئو، ایساکو و عظام را بر اساس مدل خودرو پیدا و آنلاین سفارش دهید.
          </p>

          <div class="d-flex flex-wrap gap-3">
            @auth
              <a class="btn btn-crimson btn-lg px-4" href="/all-productions">
                <i class="fas fa-store ms-2"></i>
                مشاهده کاتالوگ قطعات
              </a>
              <a class="btn btn-glass btn-lg px-4" href="/shopping-cart">
                <i class="fas fa-shopping-bag ms-2"></i>
                سبد خرید
              </a>
            @else
              <a class="btn btn-crimson btn-lg px-4" href="/#auth">
                <i class="fas fa-user-circle ms-2"></i>
                ورود یا ثبت‌نام سریع
              </a>
            @endauth
          </div>

          <div class="hero-specs">
            <div>
              <div class="hero-spec-val">ضمانت اصالت</div>
              <div class="hero-spec-lbl">برندهای معتبر جهانی و داخلی</div>
            </div>
            <div>
              <div class="hero-spec-val">جست‌وجوی دقیق</div>
              <div class="hero-spec-lbl">بر اساس خودرو، برند و دسته</div>
            </div>
            <div>
              <div class="hero-spec-val">ثبت سفارش آنی</div>
              <div class="hero-spec-lbl">سبد خرید و سوابق خرید</div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-photo-card">
            <img src="{{ asset('images/hero-parts.jpg') }}" alt="لوازم یدکی اصلی خودرو شامل دیسک ترمز، کالیپر، کلاچ و شمع موتور" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="shop-auth-section" id="auth">
    <div class="container">
      <div class="shop-card p-4 p-md-5">
        <div class="mb-4">
          <h2 class="h4 fw-bold mb-1">ورود و عضویت در فروشگاه</h2>
          <p class="text-muted mb-0">برای مشاهده کاتالوگ قطعات، ثبت نظر و مدیریت سبد خرید وارد حساب خود شوید.</p>
        </div>

        <div class="auth-grid">
          <section class="auth-pane">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h3 class="h6 fw-bold mb-0">ثبت‌نام سریع مشتری</h3>
              <span class="part-badge">کمتر از ۱ دقیقه</span>
            </div>

            <form action="/register" method="POST" class="vstack gap-3" novalidate>
              @csrf
              <input type="hidden" name="auth_context" value="register" />

              <div class="row g-2">
                <div class="col-sm-6">
                  <label for="first-name-register" class="form-label">نام</label>
                  <input value="{{ old('auth_context') === 'register' ? old('first_name') : '' }}" name="first_name" id="first-name-register" class="form-input" type="text" placeholder="امیر" autocomplete="given-name" />
                  @if(old('auth_context') === 'register') @error('first_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
                </div>
                <div class="col-sm-6">
                  <label for="last-name-register" class="form-label">نام خانوادگی</label>
                  <input value="{{ old('auth_context') === 'register' ? old('last_name') : '' }}" name="last_name" id="last-name-register" class="form-input" type="text" placeholder="امیری" autocomplete="family-name" />
                  @if(old('auth_context') === 'register') @error('last_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
                </div>
              </div>

              <div>
                <label for="email-register" class="form-label">ایمیل</label>
                <input value="{{ old('auth_context') === 'register' ? old('email') : '' }}" name="email" id="email-register" class="form-input" type="email" placeholder="you@example.com" autocomplete="email" />
                @if(old('auth_context') === 'register') @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
              </div>

              <div>
                <label for="password-register" class="form-label">رمز عبور</label>
                <input name="password" id="password-register" class="form-input" type="password" placeholder="حداقل ۸ کاراکتر" autocomplete="new-password" />
                @if(old('auth_context') === 'register') @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
              </div>

              <button type="submit" class="btn btn-crimson w-100">
                <i class="fas fa-user-plus ms-2"></i>ایجاد حساب کاربری
              </button>
            </form>
          </section>

          <section class="auth-pane">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h3 class="h6 fw-bold mb-0">ورود به حساب کاربری</h3>
              <span class="part-badge part-badge-brand">خوش آمدید</span>
            </div>

            <form action="/login" method="POST" class="vstack gap-3" novalidate>
              @csrf
              <input type="hidden" name="auth_context" value="login" />

              <div>
                <label for="email-login" class="form-label">ایمیل</label>
                <input value="{{ old('auth_context') === 'login' ? old('email') : '' }}" name="email" id="email-login" class="form-input" type="email" placeholder="you@example.com" autocomplete="email" />
                @if(old('auth_context') === 'login') @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
              </div>

              <div>
                <label for="password-login" class="form-label">رمز عبور</label>
                <input name="password" id="password-login" class="form-input" type="password" placeholder="رمز عبور" autocomplete="current-password" />
                @if(old('auth_context') === 'login') @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror @endif
              </div>

              <button type="submit" class="btn btn-dark w-100 py-2 fw-bold rounded-3">
                <i class="fas fa-sign-in-alt ms-2"></i>ورود به فروشگاه
              </button>
            </form>
          </section>
        </div>
      </div>
    </div>
  </section>
</x-layout>
