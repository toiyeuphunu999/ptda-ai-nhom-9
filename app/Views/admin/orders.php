<?php
use App\Core\Csrf;
use App\Helpers\ViewHelper;
$paymentMethods = [
    "cod" => "COD",
    "bank_transfer" => "Chuyển khoản",
    "momo" => "MoMo",
    "vnpay" => "VNPay",
    "zalopay" => "ZaloPay",
];
$paymentStatuses = [
    "pending" => "Chờ thanh toán",
    "processing" => "Đang xử lý",
    "paid" => "Đã thanh toán",
    "failed" => "Thất bại",
    "cancelled" => "Đã hủy",
    "refunded" => "Đã hoàn tiền",
];
$statusOptions = [
    "pending" => ["confirmed" => "Đã xác nhận", "cancelled" => "Hủy đơn"],
    "confirmed" => ["shipping" => "Đang giao", "cancelled" => "Hủy đơn"],
    "shipping" => ["delivered" => "Giao thành công"],
    "cancel_requested" => [
        "confirmed" => "Từ chối hủy",
        "cancelled" => "Chấp nhận hủy",
    ],
    "return_requested" => [
        "return_shipping" => "Đồng ý đổi trả",
        "return_rejected" => "Từ chối đổi trả",
    ],
    "return_shipping" => ["returned" => "Đã nhận hàng trả"],
];
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
$field =
    "block min-h-10 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
?>
<div class="space-y-6">
    <header class="flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Bán hàng</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Quản lý đơn hàng</h2>
            <p class="mt-2 text-sm text-slate-500">Theo dõi trạng thái đơn và xử lý từng bước.</p>
        </div><a class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
            href="/admin/reports"><span class="material-symbols-outlined text-[18px]"
                aria-hidden="true">analytics</span>Báo cáo thanh toán</a>
    </header>
    <?php if (
    !empty($error)
): ?><div role="alert"
        class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800"><span
            class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span><?= ViewHelper::escape(
    $error,
) ?></div><?php endif; ?>
    <?php if (
    empty($orders)
): ?><div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm"><span
            class="mx-auto flex size-12 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                class="material-symbols-outlined" aria-hidden="true">receipt_long</span></span>
        <h3 class="mt-4 text-lg font-bold text-slate-950">Chưa có đơn hàng</h3>
        <p class="mt-1 text-sm text-slate-500">Đơn hàng sẽ xuất hiện sau khi khách đặt hàng.</p>
    </div><?php else: ?><div
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1180px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.1em] text-slate-500">
                    <tr>
                        <th class="px-4 py-4">Mã đơn</th>
                        <th class="px-4 py-4">Khách hàng</th>
                        <th class="px-4 py-4">Tổng tiền</th>
                        <th class="px-4 py-4">Thanh toán</th>
                        <th class="px-4 py-4">Ngày đặt</th>
                        <th class="px-4 py-4">Trạng thái</th>
                        <th class="px-4 py-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="admin-orders-list" data-show-more-list data-show-more-step="8"
                    class="divide-y divide-slate-100"><?php foreach (
    $orders
    as $order
):

    $currentStatus = (string) $order["status"];
    $options = $statusOptions[$currentStatus] ?? [];
    ?><tr class="align-top text-slate-700 transition hover:bg-blue-50/50">
                        <td class="px-4 py-4"><a class="font-bold text-blue-800 hover:text-blue-950" href="/admin/orders/<?= (int) $order[
    "id"
] ?>">#<?= ViewHelper::escape(
    $order["order_code"],
) ?></a></td>
                        <td class="px-4 py-4"><strong class="block text-slate-900"><?= ViewHelper::escape(
    $order["customer_name"],
) ?></strong><small class="mt-1 block text-xs text-slate-500"><?= ViewHelper::escape(
    $order["customer_email"],
) ?></small></td>
                        <td class="px-4 py-4 font-bold text-slate-950"><?= ViewHelper::money(
    (int) $order["total"],
) ?></td>
                        <td class="px-4 py-4"><span
                                class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700"><?= ViewHelper::escape(
    $paymentMethods[$order["payment_method"] ?? "cod"] ??
        ($order["payment_method"] ?? "COD"),
) ?></span><small class="mt-2 block text-xs text-slate-500"><?= ViewHelper::escape(
    $paymentStatuses[$order["payment_status"] ?? "pending"] ??
        ($order["payment_status"] ?? "Chờ thanh toán"),
) ?></small></td>
                        <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-500"><?= ViewHelper::escape(
    $order["created_at"],
) ?></td>
                        <td class="px-4 py-4"><span
                                class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800"><?= ViewHelper::escape(
    ViewHelper::orderStatus($currentStatus),
) ?></span></td>
                        <td class="px-4 py-4">
                            <div class="flex min-w-[230px] flex-col gap-2"><?php if (
    $options
): ?><form method="post" action="/admin/orders/<?= (int) $order[
    "id"
] ?>/status" class="flex gap-2"><?= Csrf::field() ?><label class="sr-only" for="order-status-<?= (int) $order[
    "id"
] ?>">Chọn trạng thái đơn</label><select class="<?= $field ?>" id="order-status-<?= (int) $order[
    "id"
] ?>" name="status">
                                        <option value="">Chọn bước tiếp theo</option><?php foreach (
    $options
    as $value => $label
): ?><option value="<?= ViewHelper::escape($value) ?>"><?= ViewHelper::escape(
    $label,
) ?></option><?php endforeach; ?>
                                    </select><input class="<?= $field ?>" name="reason" type="text" maxlength="250"
                                        placeholder="Ghi chú"><button
                                        class="<?= $button ?> shrink-0 bg-blue-800 text-white hover:bg-blue-950"
                                        type="submit">Lưu</button></form><?php endif; ?><a
                                    class="<?= $button ?> w-fit border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
                                    href="/admin/orders/<?= (int) $order[
     "id"
 ] ?>">Xem chi tiết<span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                            </div>
                        </td>
                    </tr><?php
endforeach; ?></tbody>
            </table>
        </div>
    </div><button type="button" class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
        data-show-more-target="admin-orders-list" hidden>Xem thêm đơn hàng</button><?php endif; ?>
</div>