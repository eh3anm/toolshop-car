<x-layout>
  <div class="container py-4">
    <div class="shop-card p-4 p-md-5 mb-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <div class="small text-muted mb-1">
            @if(Auth::user()->role == "admin" && Auth::user()->admin)
              پنل مدیریت فروشگاه لوازم یدکی شمسی
            @else
              پنل کاربری مشتری
            @endif
          </div>
          <h1 class="h4 fw-bold mb-0">خوش آمدید، {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
          @if(Auth::user()->customer || Auth::user()->admin)
            <a class="btn btn-crimson" href="/all-productions"><i class="fas fa-box-open ms-2"></i>مشاهده کاتالوگ قطعات</a>
            @if(Auth::user()->customer)
              <a class="btn btn-outline-light" href="/shopping-cart"><i class="fas fa-shopping-bag ms-2"></i>سبد خرید</a>
            @endif
          @else
            <a class="btn btn-crimson" href="/complete-profile-user/{{ Auth::user()->id }}">تکمیل پروفایل مشتری</a>
          @endif
          <a class="btn btn-light" href="/single-profile/user/{{ Auth::user()->id }}"><i class="fas fa-user-cog ms-1"></i>تنظیمات حساب</a>
        </div>
      </div>
    </div>

    @if(Auth::user()->role == "admin" && Auth::user()->admin)
      <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-3">
          <a class="admin-tile h-100" href="/add-product">
            <span class="admin-tile-icon"><i class="fas fa-plus-circle"></i></span>
            <div>
              <div class="fw-bold">افزودن قطعه جدید</div>
              <div class="text-muted small">ثبت محصول و آپلود تصویر</div>
            </div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="admin-tile h-100" href="/add-category">
            <span class="admin-tile-icon"><i class="fas fa-layer-group"></i></span>
            <div>
              <div class="fw-bold">افزودن دسته‌بندی</div>
              <div class="text-muted small">مدیریت گروه‌های قطعات</div>
            </div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="admin-tile h-100" href="/add-brand">
            <span class="admin-tile-icon"><i class="fas fa-award"></i></span>
            <div>
              <div class="fw-bold">افزودن برند</div>
              <div class="text-muted small">ثبت برندهای تولیدکننده</div>
            </div>
          </a>
        </div>
        <div class="col-12 col-md-6 col-lg-3">
          <a class="admin-tile h-100" href="/ban-list">
            <span class="admin-tile-icon"><i class="fas fa-user-shield"></i></span>
            <div>
              <div class="fw-bold">لیست کاربران مسدود</div>
              <div class="text-muted small">مدیریت دسترسی کاربران</div>
            </div>
          </a>
        </div>
      </div>
    @endif

    @if(!(Auth::user()->customer || Auth::user()->admin))
      <div class="shop-card p-4 mt-3 text-center">
        <p class="m-0 text-muted">برای خرید قطعات ابتدا اطلاعات پروفایل خود را تکمیل کنید.</p>
      </div>
    @endif
  </div>
</x-layout>
