<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <div>
        <h1 class="h5 fw-bold mb-1">لیست محصولات</h1>
        <div class="text-muted small">از بین محصولات، آیتم موردنظر را انتخاب کنید.</div>
      </div>
      <a href="/search" class="btn btn-sm btn-outline-light">جست‌وجوی پیشرفته</a>
    </div>

    @if(count($productions) == 0)
      <div class="shop-card p-4 text-center">
        <p class="m-0 fw-bold" style="color: #ffb4b4">محصولی وجود ندارد</p>
      </div>
    @else
      <div class="row g-3">
        @foreach ($productions as $product)
          <div class="col-12 col-sm-6 col-lg-4">
            <div class="shop-card p-3 h-100">
              <a href="/single-product/product/{{ $product->id }}" class="d-block">
                <img class="w-100 rounded-4 mb-3" style="height: 220px; object-fit: cover;" src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" />
              </a>

              <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                  <a href="/single-product/product/{{ $product->id }}" class="text-white">
                    <h2 class="h6 fw-bold mb-1">{{ $product->title }}</h2>
                  </a>
                  <div class="small text-muted">{{ $product->vehicle }}</div>
                </div>
                <div class="text-end">
                  <div class="small text-muted">قیمت</div>
                  <div class="fw-bold">{{ number_format((int) $product->value) }} تومان</div>
                </div>
              </div>

              <p class="text-muted small mt-2 mb-3" style="min-height: 40px;">
                {{ $product->information }}
              </p>

              <div class="d-flex flex-wrap gap-2 mt-auto">
                <a href="/single-product/product/{{ $product->id }}" class="btn btn-sm btn-outline-light flex-grow-1">مشاهده</a>

                @if((bool)!Auth::user()->admin)
                  <form action="/add-to-order/product/{{ $product->id }}" method="POST" class="flex-grow-1">
                    @csrf
                    <button class="btn btn-sm btn-animated w-100" type="submit">افزودن به سبد</button>
                  </form>
                @endif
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
