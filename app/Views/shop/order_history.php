<?php use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <?php require dirname(__DIR__) .
        "/partials/breadcrumbs.php"; ?><header class="mt-6 border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Tài khoản</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Lịch sử đơn hàng</h1>
        <p class="mt-2 text-sm text-slate-500">Theo dõi sản phẩm đã mua và trạng thái giao hàng của bạn.</p>
    </header>
    <section class="mt-7">
        <?php if (
            empty($orders)
        ): ?><div
            class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm shadow-slate-200/60 sm:p-12">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-800"><span
                    class="material-symbols-outlined text-[28px]" aria-hidden="true">receipt_long</span></span>
            <h2 class="mt-5 text-2xl font-bold text-slate-950">Chưa có đơn hàng</h2>
            <p class="mt-2 text-sm text-slate-500">Đơn hàng của bạn sẽ xuất hiện ở đây.</p><a href="/books"
                class="<?= $button ?> mt-6 bg-orange-700 px-4 py-2.5 text-white hover:bg-orange-800"><span
                    class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>Khám phá sách</a>
        </div>
        <?php else: ?><div
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
            <div class="divide-y divide-slate-100" id="customer-order-history" data-show-more-list
                data-show-more-step="5"><?php foreach (
    $orders
    as $order
): ?><article class="p-5 sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2"><span
                                    class="text-sm font-bold text-slate-950">#<?= ViewHelper::escape(
    $order["order_code"],
) ?></span><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600"><?= ViewHelper::escape(
    ViewHelper::orderStatus((string) $order["status"]),
) ?></span></div>
                            <p class="mt-2 text-xs text-slate-500">Đặt ngày <?= ViewHelper::escape(
    $order["created_at"],
) ?></p>
                        </div>
                        <div class="text-left sm:text-right">
                            <p class="text-xs text-slate-500">Tổng tiền</p><strong
                                class="mt-1 block text-lg text-orange-700"><?= ViewHelper::money(
    (int) $order["total"],
) ?></strong>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-3 rounded-xl bg-slate-50 p-4"><?php foreach (
    $orderItems[(int) $order["id"]] ?? []
    as $item
): ?><div class="flex flex-col gap-2 text-sm sm:flex-row sm:items-center sm:justify-between"><span
                                class="font-medium text-slate-800"><?= ViewHelper::escape(
    $item["book_title"],
) ?> <span class="text-slate-500">× <?= (int) $item[
     "quantity"
 ] ?></span></span><?php if (
    $order["status"] === "completed" &&
    !empty($item["book_slug"])
):
    if (
        !empty($item["review_id"])
    ): ?><span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700"><span
                                    class="material-symbols-outlined text-[16px]"
                                    aria-hidden="true">check_circle</span>Đã đánh giá</span><?php else: ?><a
                                class="inline-flex items-center gap-1 text-xs font-semibold text-blue-800 hover:text-blue-950"
                                href="/books/<?= ViewHelper::escape(
    rawurlencode((string) $item["book_slug"]),
) ?>#reviews">Đánh giá<span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a><?php endif;
endif; ?></div><?php endforeach; ?></div><a href="/orders/<?= (int) $order[
    "id"
] ?>" class="<?= $button ?> mt-4 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50">Xem chi tiết<span
                            class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span></a>
                </article><?php endforeach; ?></div>
        </div><button type="button"
            class="<?= $button ?> mt-5 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
            data-show-more-target="customer-order-history" hidden>Xem thêm đơn hàng</button><?php endif; ?>
    </section>
</div>