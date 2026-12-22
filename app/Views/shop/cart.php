<?php
use App\Core\Csrf;
use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
$field =
    "block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <?php require dirname(__DIR__) .
        "/partials/breadcrumbs.php"; ?><header class="mt-6 border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Mua sắm</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Giỏ hàng</h1>
        <p class="mt-2 text-sm text-slate-500">Kiểm tra sách và số lượng trước khi chuyển sang bước thanh toán.</p>
    </header>
    <section class="mt-7">
        <?php if (
            !empty($error)
        ): ?><div role="alert"
            class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span><?= ViewHelper::escape(
    $error,
) ?></div><?php endif; ?>
        <?php if (empty($items)): ?>
        <div
            class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm shadow-slate-200/60 sm:p-12">
            <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-800"><span
                    class="material-symbols-outlined text-[28px]" aria-hidden="true">shopping_bag</span></span>
            <h2 class="mt-5 text-2xl font-bold text-slate-950">Giỏ hàng đang trống</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Chọn một cuốn sách để bắt đầu hành trình đọc của bạn.</p><a
                class="<?= $button ?> mt-6 bg-orange-700 text-white hover:bg-orange-800" href="/books"><span
                    class="material-symbols-outlined text-[19px]" aria-hidden="true">menu_book</span>Chọn sách</a>
        </div>
        <?php else: ?>
        <form method="post" action="/cart/update" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
            <?= Csrf::field() ?><div
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
                <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                    <h2 class="text-lg font-bold text-slate-950">Sản phẩm đã chọn</h2>
                    <p class="mt-1 text-sm text-slate-500"><?= count(
    $items,
) ?> sản phẩm trong giỏ hàng</p>
                </div>
                <div class="divide-y divide-slate-100"><?php
 $total = 0;
 foreach ($items as $item):

     $book = $item["book"];
     $quantity = $item["quantity"];
     $line = (int) $book["price"] * $quantity;
     $total += $line;
     ?><div class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                        <div class="flex min-w-0 flex-1 items-start gap-3"><span
                                class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-500"><span
                                    class="material-symbols-outlined" aria-hidden="true">menu_book</span></span>
                            <div class="min-w-0">
                                <p class="font-semibold leading-6 text-slate-900"><?= ViewHelper::escape(
    $book["title"],
) ?></p>
                                <p class="mt-1 text-sm text-slate-500"><?= ViewHelper::money(
    (int) $book["price"],
) ?> / cuốn</p>
                            </div>
                        </div>
                        <div
                            class="grid w-full grid-cols-[52px_80px_minmax(0,1fr)_40px] items-center gap-3 sm:w-[330px] sm:flex-none">
                            <label for="quantity-<?= (int) $book[
     "id"
 ] ?>" class="text-center text-xs font-semibold leading-4 text-slate-500">Số<br class="sm:hidden"> lượng</label><input
                                class="<?= $field ?> !w-20 shrink-0" id="quantity-<?= (int) $book[
     "id"
 ] ?>" name="quantity[<?= (int) $book[
    "id"
] ?>]" type="number" min="0" max="<?= (int) $book[
    "stock_quantity"
] ?>" value="<?= $quantity ?>"><strong class="min-w-0 text-right text-sm text-slate-950"><?= ViewHelper::money(
    $line,
) ?></strong><button class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-700 transition hover:bg-red-100 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-red-100"
                                type="submit" name="remove_id" value="<?= (int) $book[
    "id"
] ?>" aria-label="Xóa <?= ViewHelper::escape(
    $book["title"],
) ?>"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button></div>
                    </div><?php
 endforeach;
 ?></div>
            </div>
            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60 sm:p-6">
                <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Tóm tắt đơn</p>
                <h2 class="mt-2 text-xl font-bold text-slate-950">Tổng cộng</h2>
                <div
                    class="mt-6 flex items-center justify-between gap-4 border-b border-slate-200 pb-4 text-sm text-slate-500">
                    <span>Tạm tính</span><strong class="text-slate-900"><?= ViewHelper::money(
                    $total,
                ) ?></strong></div>
                <div class="mt-4 flex items-center justify-between gap-4 text-lg"><span
                        class="font-semibold text-slate-900">Tổng tiền</span><strong class="text-orange-700"><?= ViewHelper::money(
    $total,
) ?></strong></div>
                <div class="mt-6 grid gap-3"><a class="<?= $button ?> bg-orange-700 text-white hover:bg-orange-800"
                        href="/checkout"><span class="material-symbols-outlined text-[19px]"
                            aria-hidden="true">arrow_forward</span>Tiếp tục thanh toán</a></div>
            </aside>
        </form>
        <?php endif; ?>
    </section>
</div>