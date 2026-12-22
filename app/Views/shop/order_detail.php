<?php
use App\Core\Csrf;
use App\Helpers\ViewHelper;
$status = (string) $order["status"];
$card =
    "rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60";
$button =
    "inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
$field =
    "mt-2 block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm leading-6 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-400 focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
$tone = in_array($status, ["completed", "delivered"], true)
    ? "bg-emerald-50 text-emerald-700"
    : (in_array(
        $status,
        ["cancelled", "cancel_requested", "return_requested"],
        true,
    )
        ? "bg-orange-50 text-orange-700"
        : "bg-blue-50 text-blue-800");
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <header class="flex flex-col gap-4 border-b border-slate-200 pb-7 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Tài khoản</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Chi tiết đơn hàng</h1>
            <p class="mt-2 text-sm text-slate-500">Mã đơn: <strong class="text-slate-800">#<?= ViewHelper::escape(
        (string) $order["order_code"],
    ) ?></strong></p>
        </div><a href="/orders"
            class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"><span
                class="material-symbols-outlined text-[19px]" aria-hidden="true">arrow_back</span>Lịch sử đơn hàng</a>
    </header>
    <div class="mt-7 grid gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(300px,.6fr)]">
        <main class="space-y-6">
            <section class="<?= $card ?> overflow-hidden">
                <div
                    class="flex flex-col gap-4 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Trạng thái</p>
                        <h2 class="mt-1 text-xl font-bold text-slate-950"><?= ViewHelper::escape(
     ViewHelper::orderStatus($status),
 ) ?></h2>
                    </div><span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold <?= $tone ?>"><?= ViewHelper::escape(
    $order["created_at"],
) ?></span>
                </div>
                <div class="px-5 py-5 sm:px-6">
                    <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Sản phẩm trong đơn
                    </p>
                    <div class="divide-y divide-slate-100 rounded-xl border border-slate-200"><?php foreach (
    $order["items"]
    as $item
): ?><div class="flex flex-col gap-2 px-4 py-4 sm:flex-row sm:items-center sm:justify-between"><span
                                class="font-medium text-slate-800"><?= ViewHelper::escape(
    $item["book_title"],
) ?> <span class="text-slate-500">× <?= (int) $item[
     "quantity"
 ] ?></span></span><strong class="text-sm text-slate-950"><?= ViewHelper::money(
    (int) $item["line_total"],
) ?></strong></div><?php endforeach; ?><div class="flex items-center justify-between bg-slate-50 px-4 py-4"><span
                                class="font-semibold text-slate-700">Tổng tiền</span><strong
                                class="text-xl text-orange-700"><?= ViewHelper::money(
    (int) $order["total"],
) ?></strong></div>
                    </div>
                </div>
            </section>

            <?php if (
                in_array($status, ["pending", "confirmed"], true)
            ): ?><form class="<?= $card ?> p-5 sm:p-6" method="post" action="/orders/<?= (int) $order[
     "id"
 ] ?>/cancel"><?= Csrf::field() ?><div class="flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-red-50 text-red-700"><span
                            class="material-symbols-outlined" aria-hidden="true">cancel</span></span>
                    <h2 class="text-lg font-bold text-slate-950"><?= $status ===
"pending"
    ? "Hủy đơn hàng"
    : "Yêu cầu hủy đơn hàng" ?></h2>
                </div><label for="cancel-reason" class="mt-5 block text-sm font-semibold text-slate-800">Lý do
                    hủy<textarea class="<?= $field ?> min-h-24 resize-y" id="cancel-reason" name="reason" rows="3"
                        required></textarea></label><button
                    class="<?= $button ?> mt-4 bg-red-700 text-white hover:bg-red-800" type="submit">Gửi yêu cầu
                    hủy</button></form><?php endif; ?>
            <?php if (
                $status === "delivered"
            ): ?><div class="grid gap-6 lg:grid-cols-2">
                <form class="<?= $card ?> p-5 sm:p-6" method="post" action="/orders/<?= (int) $order[
     "id"
 ] ?>/confirm-received"><?= Csrf::field() ?><span
                        class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><span
                            class="material-symbols-outlined" aria-hidden="true">task_alt</span></span>
                    <h2 class="mt-4 text-lg font-bold text-slate-950">Xác nhận đã nhận hàng</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">Đơn hàng sẽ chuyển sang hoàn tất và được tính vào
                        doanh thu.</p><button class="<?= $button ?> mt-5 bg-emerald-700 text-white hover:bg-emerald-800"
                        type="submit">Tôi đã nhận được hàng</button>
                </form>
                <form class="<?= $card ?> p-5 sm:p-6" method="post" action="/orders/<?= (int) $order[
     "id"
 ] ?>/return" enctype="multipart/form-data"><?= Csrf::field() ?><span
                        class="flex size-10 items-center justify-center rounded-xl bg-orange-50 text-orange-700"><span
                            class="material-symbols-outlined" aria-hidden="true">assignment_return</span></span>
                    <h2 class="mt-4 text-lg font-bold text-slate-950">Yêu cầu đổi trả</h2><label for="return-reason"
                        class="mt-4 block text-sm font-semibold text-slate-800">Lý do<textarea
                            class="<?= $field ?> min-h-24 resize-y" id="return-reason" name="reason" rows="3"
                            required></textarea></label><label for="return-image"
                        class="mt-4 block text-sm font-semibold text-slate-800">Hình ảnh sản phẩm<input
                            class="<?= $field ?> file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-blue-800"
                            id="return-image" name="return_image" type="file" accept="image/jpeg,image/png,image/webp"
                            required></label><button
                        class="<?= $button ?> mt-4 border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
                        type="submit">Gửi yêu cầu đổi trả</button>
                </form>
            </div><?php endif; ?>
            <?php
            if (
                $status === "cancel_requested"
            ): ?><div
                class="flex items-start gap-3 rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4 text-sm text-orange-900">
                <span class="material-symbols-outlined" aria-hidden="true">schedule</span>Yêu cầu hủy đang chờ Admin xác
                nhận.</div><?php endif;
            if (
                $status === "return_requested"
            ): ?><div
                class="flex items-start gap-3 rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4 text-sm text-orange-900">
                <span class="material-symbols-outlined" aria-hidden="true">schedule</span>Yêu cầu đổi trả đang được
                Admin kiểm tra.</div><?php endif;
            if (
                !empty($order["cancel_reason"])
            ): ?><div class="rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4 text-sm text-orange-900">
                <strong>Lý do hủy:</strong> <?= ViewHelper::escape(
    (string) $order["cancel_reason"],
) ?></div><?php endif;
            if (
                !empty($order["return_review_reason"])
            ): ?><div class="rounded-2xl border border-orange-200 bg-orange-50 px-5 py-4 text-sm text-orange-900">
                <strong>Ghi chú đổi trả:</strong> <?= ViewHelper::escape(
    (string) $order["return_review_reason"],
) ?></div><?php endif;
            ?>
        </main>
        <aside class="space-y-6">
            <section class="<?= $card ?> p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                            class="material-symbols-outlined" aria-hidden="true">local_shipping</span></span>
                    <h2 class="text-lg font-bold text-slate-950">Thông tin nhận hàng</h2>
                </div>
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Người nhận</dt>
                        <dd class="mt-1 font-semibold text-slate-900"><?= ViewHelper::escape(
     $order["shipping_name"],
 ) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Liên hệ</dt>
                        <dd class="mt-1 leading-6 text-slate-800"><?= ViewHelper::escape(
    $order["shipping_phone"],
) ?><br><?= ViewHelper::escape(
    $order["shipping_email"],
) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Địa chỉ</dt>
                        <dd class="mt-1 leading-6 text-slate-800"><?= ViewHelper::escape(
    $order["shipping_address"],
) ?></dd>
                    </div>
                </dl>
            </section>
            <section class="<?= $card ?> p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><span
                            class="material-symbols-outlined" aria-hidden="true">payments</span></span>
                    <h2 class="text-lg font-bold text-slate-950">Thanh toán</h2>
                </div>
                <dl class="space-y-4 text-sm">
                    <div>
                        <dt class="text-slate-500">Phương thức</dt>
                        <dd class="mt-1 font-semibold text-slate-900"><?= ViewHelper::escape(
     ViewHelper::paymentMethod((string) $order["payment_method"]),
 ) ?></dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Trạng thái</dt>
                        <dd class="mt-1 font-semibold text-slate-900"><?= ViewHelper::escape(
    ViewHelper::paymentStatus((string) $order["payment_status"]),
) ?></dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
    <section class="<?= $card ?> mt-6 p-5 sm:p-6">
        <div class="mb-5 flex items-center gap-3"><span
                class="flex size-10 items-center justify-center rounded-xl bg-slate-100 text-slate-700"><span
                    class="material-symbols-outlined" aria-hidden="true">history</span></span>
            <h2 class="text-lg font-bold text-slate-950">Lịch sử xử lý</h2>
        </div>
        <ol class="relative space-y-5 border-l border-slate-200 pl-5"><?php foreach (
     $order["history"]
     as $history
 ): ?><li class="relative"><span
                    class="absolute -left-[25px] top-0.5 size-3 rounded-full border-2 border-white bg-blue-600 ring-1 ring-blue-200"></span>
                <p class="text-sm font-semibold text-slate-900"><?= ViewHelper::escape(
    ViewHelper::orderStatus((string) $history["to_status"]),
) ?></p>
                <p class="mt-1 text-sm leading-6 text-slate-600"><?= ViewHelper::escape(
    (string) $history["note"],
) ?></p><time class="mt-1 block text-xs text-slate-400"><?= ViewHelper::escape(
    (string) $history["created_at"],
) ?></time>
            </li><?php endforeach; ?></ol>
    </section>
</div>