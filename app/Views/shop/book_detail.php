<!-- Lucian UX/UI Prompt #016 · MIT License (c) 2026 Seokwoooo · https://lucianlabs.dev/uxui-prompt/#016 -->
<?php
use App\Core\Csrf;
use App\Helpers\ViewHelper;
$detailBook = $book;
$inStock = (int) $detailBook["stock_quantity"] > 0;
$reviewRating = max(1, min(5, (int) ($_POST["rating"] ?? 5)));
?>
<div
    class="container page-head w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] p-[28px_0_18px]"><?php require dirname(
    __DIR__,
) . "/partials/breadcrumbs.php"; ?></div>
<section
    class="container detail-grid w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] grid grid-cols-[minmax(250px,390px)_1fr] gap-[52px] p-[22px_0_42px] max-[800px]:grid-cols-1 max-[560px]:gap-6">
    <div class="detail-media min-w-0">
        <div
            class="detail-cover [&_img]:block [&_img]:w-[100%] [&_img]:h-full [&_img]:object-cover relative aspect-[2/3] max-w-[390px] overflow-hidden border border-slate-200 bg-blue-50 max-[560px]:max-w-[280px]">
            <img src="<?= ViewHelper::escape(
            ViewHelper::bookImage($detailBook),
        ) ?>" alt="Bìa sách <?= ViewHelper::escape(
    $detailBook["title"],
) ?>">
            <div
                class="cover-caption absolute right-2 bottom-2 p-[3px_6px] bg-[rgba(255,255,255,.9)] text-slate-500 text-[10px]">
                Ảnh bìa sách</div>
        </div>
        <p
            class="detail-media-note flex items-center gap-1.5 m-[10px_0_0] text-slate-600 text-[11px] [&.material-symbols-outlined]:text-[15px]">
            <span
                class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                aria-hidden="true">image</span> Hình ảnh minh họa sản phẩm</p>
    </div>
    <div class="detail-copy max-w-[680px] pt-[8px] [&_h1]:mb-[10px] [&_h1]:text-blue-950">
        <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase"><?= ViewHelper::escape(
            $detailBook["category_name"] ?? "Sách",
        ) ?></p>
        <h1><?= ViewHelper::escape($detailBook["title"]) ?></h1>
        <p class="book-author m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Tác giả:
            <strong><?= ViewHelper::escape(
            $detailBook["author"],
        ) ?></strong></p>
        <div
            class="detail-rating flex gap-2.5 items-center text-slate-500 text-[13px] [&_a]:inline-flex [&_a]:items-center [&_a]:min-h-[32px]">
            <span
                class="review-stars text-amber-500 tracking-[2px] [&.material-symbols-outlined]:text-base [&.material-symbols-outlined]:align-[-3px] text-[#9a3412]"><span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">star</span> <?= $reviewSummary[
            "total"
        ]
            ? number_format((float) $reviewSummary["average"], 1) . "/5"
            : "Mới" ?></span><span><?= (int) $reviewSummary[
    "total"
] ?> đánh giá</span><a href="#reviews">Xem đánh giá</a></div>
        <div class="detail-price flex items-baseline gap-2.5 m-[18px_0]"><span
                class="book-price large-price mt-2 text-red-600 text-base font-bold text-2xl"><?= ViewHelper::money(
            (int) $detailBook["price"],
        ) ?></span><?php if (
    (int) ($detailBook["original_price"] ?? 0) > (int) $detailBook["price"]
): ?><del><?= ViewHelper::money(
    (int) $detailBook["original_price"],
) ?></del><span class="saving-note text-green-600 text-xs text-green-800">Tiết kiệm <?= ViewHelper::money(
    (int) $detailBook["original_price"] - (int) $detailBook["price"],
) ?></span><?php endif; ?></div>
        <div
            class="detail-purchase-panel m-[20px_0] p-[18px] border border-slate-300 rounded bg-blue-50 [&.stock-note]:text-xs [&.stock-note]:text-green-800">
            <div
                class="detail-stock-row flex items-center justify-between gap-3 mb-[14px] max-[560px]:items-start max-[560px]:flex-col">
                <span
                    class="stock-state <?= $inStock
                ? "is-available"
                : "is-empty" ?> inline-flex items-center gap-[5px] font-bold [&.material-symbols-outlined]:text-[17px] [&.is-available]:text-green-600 [&.is-empty]:text-red-600 [&.is-available]:text-green-800"><span
                        class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                        aria-hidden="true"><?= $inStock
     ? "check_circle"
     : "cancel" ?></span><?= $inStock
    ? "Còn hàng"
    : "Tạm hết hàng" ?></span><span class="stock-note text-green-600 text-[13px]"><?= $inStock
    ? "Còn " . (int) $detailBook["stock_quantity"] . " bản trong kho"
    : "Vui lòng quay lại sau" ?></span></div>
            <?php if (
                $inStock
            ): ?><form method="post" action="/cart/add/<?= (int) $detailBook[
    "id"
] ?>"><?= Csrf::field() ?><button
                    class="button button-primary !bg-[#c2410c] !text-white !border-[#c2410c] hover:!bg-[#9a3412] hover:!border-[#9a3412] detail-cart-button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2 border-orange-500 bg-orange-500 text-white hover:border-orange-600 hover:bg-orange-600 hover:text-white bg-orange-700 border-orange-700 hover:bg-orange-800 hover:border-orange-800 hover:[border-color:#7c2d12] w-[100%] min-h-[46px]"
                    type="submit"><span
                        class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                        aria-hidden="true">shopping_bag</span>Thêm vào giỏ hàng</button></form><?php else: ?><button
                class="button detail-cart-button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2 w-[100%] min-h-[46px]"
                type="button" disabled>Hiện chưa thể thêm vào giỏ</button><?php endif; ?>
            <?php
            if (
                is_array($currentUser ?? null)
            ): ?><form class="wishlist-detail-form mt-[10px]" method="post" action="/wishlist/add/<?= (int) $detailBook[
    "id"
] ?>"><?= Csrf::field() ?><button
                    class="button wishlist-detail-button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2 gap-[5px] p-[6px_8px] border-slate-200 text-[11px] [&.material-symbols-outlined]:text-[17px] [&.material-symbols-outlined]:text-[#c2410c] w-[100%]"
                    type="submit"><span
                        class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                        aria-hidden="true">favorite_border</span>Lưu vào yêu thích</button></form><?php endif;
            if (
                trim((string) ($detailBook["preview_content"] ?? "")) !== ""
            ): ?><a
                class="button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2"
                href="#preview">Đọc thử</a><?php endif;
            ?><p
                class="detail-purchase-hint flex items-start gap-1.5 m-[12px_0_0] text-slate-600 text-xs [&.material-symbols-outlined]:shrink-0 [&.material-symbols-outlined]:text-base">
                <span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">info</span> Bạn có thể kiểm tra lại thông tin nhận hàng ở bước thanh toán.</p>
        </div>
        <div
            class="book-meta grid grid-cols-3 gap-2.5 m-[22px_0] [&>div]:p-[12px] [&>div]:border border-slate-200 [&>div]:bg-blue-50 [&_span]:block [&_strong]:block [&_span]:text-slate-500 [&_span]:text-[11px] [&_strong]:mt-[3px] [&_strong]:text-[13px] max-[560px]:grid-cols-1 gap-4">
            <div><span>Nhà xuất bản</span><strong><?= ViewHelper::escape(
            (string) ($detailBook["publisher"] ?: "Đang cập nhật"),
        ) ?></strong></div>
            <div><span>Danh mục</span><strong><?= ViewHelper::escape(
    (string) ($detailBook["category_name"] ?? "Đang cập nhật"),
) ?></strong></div>
            <div><span>Mã sách</span><strong>MB<?= str_pad(
    (string) (int) $detailBook["id"],
    6,
    "0",
    STR_PAD_LEFT,
) ?></strong></div>
        </div>
    </div>
</section>
<?php if (
    trim((string) ($detailBook["preview_content"] ?? "")) !== ""
): ?><section id="preview"
    class="container section w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] py-8">
    <article class="info-card product-preview border border-slate-200 rounded bg-white p-6 shadow-sm">
        <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Đọc thử</p>
        <h2>Một phần nội dung sách</h2>
        <div><?= ViewHelper::richText(
    (string) $detailBook["preview_content"],
) ?></div>
    </article>
</section><?php endif; ?>
<section
    class="container section product-details-layout w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] py-8 grid grid-cols-[minmax(0,1.5fr)_minmax(280px,1fr)] gap-5 max-[800px]:grid-cols-1">
    <article
        class="info-card product-description border border-slate-200 rounded bg-white p-6 shadow-sm [&_p:last-child]:mb-[0] [&_p:last-child]:text-slate-600 [&_p:last-child]:text-sm [&_p:last-child]:leading-[1.75] [&_p:last-child]:whitespace-normal">
        <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Giới thiệu sản phẩm
        </p>
        <h2>Mô tả sách</h2>
        <div><?= ViewHelper::richText(
        (string) $detailBook["description"],
    ) ?></div>
    </article>
    <aside
        class="info-card product-service-card border border-slate-200 rounded bg-white p-6 shadow-sm [&_ul]:grid [&_ul]:gap-4 [&_ul]:m-0 [&_ul]:p-[0] [&_ul]:list-none [&_li]:flex [&_li]:gap-2.5 [&_li>.material-symbols-outlined]:shrink-0 [&_li>.material-symbols-outlined]:text-[#c2410c] [&_strong]:block [&_small]:block [&_strong]:text-blue-950 [&_strong]:text-[13px] [&_small]:mt-[3px] [&_small]:text-slate-600 [&_small]:text-xs">
        <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Mua sắm an tâm</p>
        <h2>Thông tin dịch vụ</h2>
        <ul>
            <li><span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">local_shipping</span>
                <div><strong>Giao hàng tận nơi</strong><small>Thông tin nhận hàng được xác nhận ở checkout.</small>
                </div>
            </li>
            <li><span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">payments</span>
                <div><strong>Thanh toán COD</strong><small>Thanh toán khi nhận hàng.</small></div>
            </li>
            <li><span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">receipt_long</span>
                <div><strong>Theo dõi đơn hàng</strong><small>Xem trạng thái trong tài khoản.</small></div>
            </li>
        </ul>
    </aside>
</section>
<?php if (
    !empty($relatedBooks)
): ?><section
    class="container section related-books w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] py-8">
    <div
        class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
        <div>
            <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Có thể bạn cũng
                thích</p>
            <h2>Sách cùng danh mục</h2>
        </div><a href="/categories/<?= ViewHelper::escape(
    (string) ($detailBook["category_slug"] ?? ""),
) ?>">Xem danh mục</a>
    </div>
    <div
        class="book-grid grid grid-cols-5 gap-4 max-[1050px]:grid-cols-4 max-[800px]:grid-cols-3 max-[560px]:grid-cols-2 max-[560px]:gap-2.5 gap-5 max-[560px]:gap-3.5 gap-y-[24px] gap-x-5 gap-y-6 items-stretch [&>.book-card]:h-full"><?php foreach (
    $relatedBooks
    as $relatedBook
):
    $book = $relatedBook;
    require dirname(__DIR__) . "/partials/book_card.php";
endforeach; ?></div>
</section><?php $book = $detailBook;endif; ?>
<section id="reviews"
    class="container section reviews-section w-[min(1240px,calc(100%_-_32px))] mx-auto max-[800px]:w-[min(100%_-_24px,1240px)] py-8">
    <div
        class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
        <div>
            <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Phản hồi khách
                hàng</p>
            <h2>Đánh giá và nhận xét</h2>
        </div>
    </div>
    <div
        class="review-summary-card flex items-center justify-between gap-4 mb-[18px] px-5 py-[18px] border border-slate-200 rounded bg-white [&_p]:m-0 [&_p]:text-slate-600 [&_p]:text-[13px] [&.review-stars]:ml-[5px] max-[560px]:items-start max-[560px]:flex-col">
        <div><span class="review-summary-score text-blue-950 text-[28px] font-bold"><?= $reviewSummary[
    "total"
]
    ? number_format((float) $reviewSummary["average"], 1)
    : "—" ?></span><span
                class="review-stars text-amber-500 tracking-[2px] [&.material-symbols-outlined]:text-base [&.material-symbols-outlined]:align-[-3px] text-[#9a3412]"><span
                    class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                    aria-hidden="true">star</span> / 5</span></div>
        <p><?= $reviewSummary[
    "total"
]
    ? "Từ " . (int) $reviewSummary["total"] . " đánh giá của khách hàng."
    : "Chưa có đánh giá cho sách này." ?></p>
    </div><?php
if (
    !empty($error)
): ?><div class="notice px-3.5 py-3 mb-4 border-l-[3px] border-orange-500 bg-orange-50 text-orange-900"><?= ViewHelper::escape(
    $error,
) ?></div><?php endif;
if (
    $canReview
): ?><form
        class="form-card review-form border border-slate-200 rounded bg-white p-6 shadow-sm grid gap-2 [&_label]:mt-1.5 [&_label]:text-slate-900 [&_label]:text-[13px] [&_label]:font-bold [&_select]:min-h-10 [&_select]:leading-[1.4] [&_select]:cursor-pointer [&_select_option]:px-3 py-2 [&_select_option]:bg-white [&_select_option]:text-slate-900 [&_select:hover]:[border-color:#94a3b8] [&_select:focus-visible]:[border-color:#1e3a5f] [&_select:focus-visible]:[outline:2px_solid_#dbeafe] [&_select:focus-visible]:outline-offset-1 [&_select]:appearance-none [&_select]:[background-repeat:no-repeat] [&_select]:[background-position:right_12px_center] [&_select]:[background-size:16px_16px] [&_select]:pr-10 max-w-none"
        method="post" action="/books/<?= (int) $detailBook[
    "id"
] ?>/reviews"><?= Csrf::field() ?><label>Chấm sao<select
                class="block min-h-10 w-full cursor-pointer rounded-md border border-[#cbd5e1] bg-white px-3 py-2 text-sm text-[#172033] outline-none transition hover:border-[#94a3b8] focus:border-[#1e3a5f] focus:ring-4 focus:ring-[#dbeafe] disabled:cursor-not-allowed disabled:bg-[#f1f5f9]"
                name="rating">
                <option value="5">5 sao</option>
                <option value="4">4 sao</option>
                <option value="3">3 sao</option>
                <option value="2">2 sao</option>
                <option value="1">1 sao</option>
            </select></label><label>Nhận xét<textarea
                class="block min-h-24 w-full resize-y rounded-md border border-[#cbd5e1] bg-white px-3 py-2 text-sm leading-6 text-[#172033] outline-none transition placeholder:text-[#94a3b8] hover:border-[#94a3b8] focus:border-[#1e3a5f] focus:ring-4 focus:ring-[#dbeafe] disabled:cursor-not-allowed disabled:bg-[#f1f5f9]"
                name="comment" rows="4" maxlength="2000" required
                placeholder="Chia sẻ trải nghiệm của bạn"></textarea></label><button
            class="button button-primary !bg-[#c2410c] !text-white !border-[#c2410c] hover:!bg-[#9a3412] hover:!border-[#9a3412] inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2 border-orange-500 bg-orange-500 text-white hover:border-orange-600 hover:bg-orange-600 hover:text-white bg-orange-700 border-orange-700 hover:bg-orange-800 hover:border-orange-800 hover:[border-color:#7c2d12]"
            type="submit">Gửi đánh giá</button></form><?php endif;
?><div class="review-list grid gap-3 mt-[18px] gap-4"><?php foreach (
    $reviews
    as $review
): ?><article
            class="review-item p-[15px] border border-slate-200 rounded bg-white [&_p]:m-[8px_0] [&_p]:whitespace-normal">
            <div
                class="review-item-head flex items-center justify-between gap-3 [&.review-stars]:whitespace-nowrap max-[560px]:items-start max-[560px]:flex-col max-[560px]:gap-[5px]">
                <strong><?= ViewHelper::escape(
    $review["user_name"],
) ?></strong><span
                    class="review-stars text-amber-500 tracking-[2px] [&.material-symbols-outlined]:text-base [&.material-symbols-outlined]:align-[-3px] text-[#9a3412]"><?php for (
    $star = 1;
    $star <= 5;
    $star++
): ?><span class="material-symbols-outlined [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none]"
                        aria-hidden="true"><?= $star <=
(int) $review["rating"]
    ? "star"
    : "star_border" ?></span><?php endfor; ?></span></div>
            <p><?= nl2br(
    ViewHelper::escape($review["comment"]),
) ?></p>
        </article><?php endforeach; ?></div>
</section>