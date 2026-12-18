<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
      <div>
        <h1 class="h4 fw-bold mb-1">کاتالوگ لوازم یدکی خودرو</h1>
        <div class="text-muted small">قطعات اصلی با تفکیک برند، دسته‌بندی و خودروی سازگار</div>
      </div>
      <div class="d-flex gap-2">
        <a href="/search" class="btn btn-sm btn-outline-light px-3"><i class="fas fa-sliders-h ms-1"></i>جست‌وجوی پیشرفته</a>
        @if(Auth::user()->admin)
          <a href="/add-product" class="btn btn-sm btn-crimson px-3"><i class="fas fa-plus ms-1"></i>افزودن قطعه</a>
        @endif
      </div>
    </div>

    @if(count($productions) == 0)
      <div class="shop-card p-5 text-center">
        <p class="m-0 fw-bold text-muted">هیچ محصولی در فروشگاه ثبت نشده است.</p>
      </div>
    @else
      <div class="row g-4">
        @foreach ($productions as $product)
          <div class="col-12 col-sm-6 col-lg-4">
            <div class="shop-card shop-card-interactive p-3 h-100 d-flex flex-column">
              <a href="/single-product/product/{{ $product->id }}" class="d-block overflow-hidden rounded-4 mb-3">
                <img class="w-100 d-block" style="aspect-ratio: 5 / 4; object-fit: cover;" src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" />
              </a>

              <div class="d-flex flex-wrap gap-1 mb-2">
                @if($product->brand)
                  <span class="part-badge part-badge-brand">{{ $product->brand->name }}</span>
                @endif
                @if($product->category)
                  <span class="part-badge">{{ $product->category->name }}</span>
                @endif
              </div>

              <a href="/single-product/product/{{ $product->id }}" class="text-dark">
                <h2 class="h6 fw-bold mb-1">{{ $product->title }}</h2>
              </a>
              <div class="small text-muted mb-2"><i class="fas fa-car ms-1"></i>{{ $product->vehicle }}</div>

              <p class="text-muted small mb-3" style="line-height: 1.65;">
                {{ $product->information }}
              </p>

              <div class="mt-auto pt-3 border-top">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="small text-muted">قیمت قطعه</span>
                  <span class="price-tag">{{ number_format((int) $product->value) }} <small class="fs-6 fw-normal text-muted">تومان</small></span>
                </div>

                <div class="d-flex gap-2">
                  <a href="/single-product/product/{{ $product->id }}" class="btn btn-sm btn-outline-light flex-grow-1">جزئیات</a>
                  @if((bool)!Auth::user()->admin)
                    <form action="/add-to-order/product/{{ $product->id }}" method="POST" class="flex-grow-1">
                      @csrf
                      <button class="btn btn-sm btn-crimson w-100" type="submit">
                        <i class="fas fa-cart-plus ms-1"></i>افزودن به سبد
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-4">
        {{ $productions->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</x-layout>
