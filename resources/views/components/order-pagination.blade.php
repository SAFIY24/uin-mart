
@if($orders->hasPages())

<style>
    .order-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 8px;
    }

    .order-page-summary {
        color: #777;
        font-size: 13px;
        margin: 0;
    }

    .order-page-buttons {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .order-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        min-height: 36px;
        box-sizing: border-box;
        padding: 8px 13px;
        border: 1px solid #e6dcde;
        border-radius: 8px;
        background: #fff;
        color: #800e19 !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all .2s ease;
    }

    a.order-page-btn:hover {
        background: #faf0f1;
        border-color: #800e19;
    }

    .order-page-btn.active {
        background: #800e19 !important;
        color: #fff !important;
        border-color: #800e19;
    }

    .order-page-btn.disabled {
        background: #f5f5f5;
        color: #aaa !important;
        border-color: #eee;
        cursor: not-allowed;
    }

    @media (max-width: 600px) {
        .order-pagination,
        .order-page-buttons {
            justify-content: center;
        }

        .order-page-summary {
            width: 100%;
            text-align: center;
        }
    }
</style>

<nav class="order-pagination"
     aria-label="Navigasi halaman {{ $paginationLabel ?? 'pesanan' }}">

    <p class="order-page-summary">
        Menampilkan
        {{ $orders->firstItem() }}&ndash;{{ $orders->lastItem() }}
       dari {{ $orders->total() }} {{ $paginationLabel ?? 'pesanan' }}
    </p>

    <div class="order-page-buttons">

        @if($orders->onFirstPage())

            <span class="order-page-btn disabled"
                  aria-disabled="true">
                &lsaquo; Sebelumnya
            </span>

        @else

            <a href="{{ $orders->previousPageUrl() }}"
               class="order-page-btn">
                &lsaquo; Sebelumnya
            </a>

        @endif

        @foreach($orders->getUrlRange(
            max(1, $orders->currentPage() - 2),
            min(
                $orders->lastPage(),
                $orders->currentPage() + 2
            )
        ) as $page => $url)

            @if($page == $orders->currentPage())

                <span class="order-page-btn active"
                      aria-current="page">
                    {{ $page }}
                </span>

            @else

                <a href="{{ $url }}"
                   class="order-page-btn">
                    {{ $page }}
                </a>

            @endif

        @endforeach

        @if($orders->hasMorePages())

            <a href="{{ $orders->nextPageUrl() }}"
               class="order-page-btn">
                Berikutnya &rsaquo;
            </a>

        @else

            <span class="order-page-btn disabled"
                  aria-disabled="true">
                Berikutnya &rsaquo;
            </span>

        @endif

    </div>

</nav>

@endif
