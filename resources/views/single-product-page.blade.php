<x-layout>
  <div class="container py-4">
    <div class="shop-card p-4 p-md-5">
      <div class="row g-4 align-items-start">
        <div class="col-lg-5">
          <img class="w-100 rounded-4 border" style="height: 360px; object-fit: cover;" src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" />

          <div class="d-flex flex-wrap gap-2 mt-3">
            @if($product->brand)
              <form action="/search-brand/{{ $product->brand->name }}/result" method="GET">
                <button type="submit" class="part-badge part-badge-brand border-0">برند: {{ $product->brand->name }}</button>
              </form>
            @endif
            @if($product->category)
              <form action="/search-category/{{ $product->category->name }}/result" method="GET">
                <button type="submit" class="part-badge">دسته‌بندی: {{ $product->category->name }}</button>
              </form>
            @endif
            <span class="part-badge"><i class="fas fa-car"></i> {{ $product->vehicle }}</span>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="d-flex flex-column h-100">
            <div class="mb-3">
              <div class="small text-muted mb-1">کد قطعه #{{ $product->id }}</div>
              <h1 class="h3 fw-bold mb-2">{{ $product->title }}</h1>
              <p class="text-muted mb-0" style="line-height: 1.8;">{{ $product->information }}</p>
            </div>

            <div class="shop-card-2 p-4 rounded-4 my-3">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <div class="small text-muted">قیمت نهایی قطعه</div>
                  <div class="h4 fw-bold mb-0">{{ number_format((int) $product->value) }} <small class="fs-6 text-muted">تومان</small></div>
                </div>
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-3">موجود در انبار</span>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
              @if((bool)!Auth::user()->admin)
                <form action="/add-to-order/product/{{ $product->id }}" method="POST">
                  @csrf
                  <button class="btn btn-crimson px-4" type="submit"><i class="fas fa-cart-plus ms-2"></i>افزودن به سبد خرید</button>
                </form>
              @endif

              <form action="/show-all-comments/product/{{ $product->id }}" method="GET">
                <button class="btn btn-outline-light px-3" type="submit"><i class="far fa-comments ms-1"></i>مشاهده نظرات</button>
              </form>

              @if ((bool) Auth::user()->admin)
                <form action="/delete-from-product-list/product/{{ $product->id }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger rounded-3" type="submit">حذف محصول از فروشگاه</button>
                </form>
              @endif
            </div>

            @if(Auth::user()->customer && Auth::user()->customer->orders()->where('product_id', $product->id)->exists())
              <div class="mt-3">
                <form action="/comment-form/{{ $product->id }}" method="GET">
                  <button class="btn btn-sm btn-outline-light" type="submit"><i class="fas fa-pen ms-1"></i>ثبت دیدگاه برای این قطعه</button>
                </form>
              </div>
            @endif

            <div class="mt-auto pt-4">
              <a href="/all-productions" class="btn btn-sm btn-light"><i class="fas fa-arrow-right ms-1"></i>بازگشت به کاتالوگ</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
