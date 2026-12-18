<x-layout>
  <div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
      <div>
        <h1 class="h4 fw-bold mb-1">سبد خرید شما</h1>
        <div class="text-muted small">بازبینی قطعات انتخاب‌شده پیش از ثبت نهایی سفارش</div>
      </div>
      <a href="/all-productions" class="btn btn-sm btn-outline-light px-3"><i class="fas fa-arrow-right ms-1"></i>ادامه خرید</a>
    </div>

    @if($productions->isEmpty())
      <div class="shop-card p-5 text-center">
        <p class="m-0 fw-bold fs-5">سبد خرید شما خالی است</p>
        <p class="text-muted small mt-2 mb-3">برای انتخاب قطعات مورد نیاز به کاتالوگ فروشگاه سر بزنید.</p>
        <a href="/all-productions" class="btn btn-crimson">مشاهده کاتالوگ قطعات</a>
      </div>
    @else
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="d-flex flex-column gap-3">
            @foreach ($productions as $product)
              <div class="shop-card p-3 p-md-4">
                <div class="d-flex gap-3 align-items-start">
                  <a href="/single-product/product/{{ $product->id }}" class="flex-shrink-0">
                    <img class="cart-item-thumb" src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy" />
                  </a>

                  <div class="flex-grow-1">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                      <div>
                        <a href="/single-product/product/{{ $product->id }}" class="text-dark">
                          <h2 class="h6 fw-bold mb-1">{{ $product->title }}</h2>
                        </a>
                        <div class="small text-muted"><i class="fas fa-car ms-1"></i>{{ $product->vehicle }}</div>
                      </div>
                      <div class="text-md-end">
                        <div class="small text-muted">قیمت واحد</div>
                        <div class="price-tag">{{ number_format((int) $product->value) }} <small class="fs-6 fw-normal text-muted">تومان</small></div>
                      </div>
                    </div>

                    <p class="text-muted small mt-2 mb-3">{{ $product->information }}</p>

                    <div class="d-flex flex-wrap gap-2">
                      <a href="/single-product/product/{{ $product->id }}" class="btn btn-sm btn-outline-light">مشاهده قطعه</a>
                      @if((bool)Auth::user()->customer)
                        <form action="/delete-from-order/order/{{ $product->order_row_id ?? $product->orders->first()->id }}" method="POST">
                          @csrf
                          @method("DELETE")
                          <button class="btn btn-sm btn-outline-danger rounded-3" type="submit"><i class="fas fa-trash-alt ms-1"></i>حذف</button>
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
        </div>

        <div class="col-lg-4">
          <div class="shop-card p-4">
            <h3 class="h6 fw-bold mb-3">خلاصه سفارش</h3>
            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
              <span>تعداد اقلام</span>
              <span class="fw-bold text-dark">{{ $productions->total() }} قطعه</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="text-muted">مبلغ قابل پرداخت</span>
              <span class="price-tag">{{ number_format((int) $fee) }} <small class="fs-6 fw-normal text-muted">تومان</small></span>
            </div>

            <div class="shop-divider my-3"></div>

            <form action="/buy-cart" method="POST">
              @csrf
              <button class="btn btn-crimson w-100 py-2" type="submit"><i class="fas fa-check-circle ms-2"></i>تأیید و ثبت نهایی سفارش</button>
            </form>

            <p class="text-muted small mt-3 mb-0">سفارش پس از تأیید به‌صورت تراکنشی در سوابق خرید شما ثبت می‌شود.</p>
          </div>
        </div>
      </div>
    @endif
  </div>
</x-layout>
