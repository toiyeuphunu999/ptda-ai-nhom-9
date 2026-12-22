<?php use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="space-y-6">
    <header class="flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Người dùng</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Quản lý khách hàng</h2>
            <p class="mt-2 text-sm text-slate-500">Chỉnh sửa hồ sơ, quyền mua và số dư ví theo từng tài khoản.</p>
        </div><a class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
            href="/admin/reports"><span class="material-symbols-outlined text-[18px]"
                aria-hidden="true">analytics</span>Xem phân tích</a>
    </header>
    <?php if (
    empty($customers)
): ?><div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm"><span
            class="mx-auto flex size-12 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                class="material-symbols-outlined" aria-hidden="true">group</span></span>
        <h3 class="mt-4 text-lg font-bold text-slate-950">Chưa có khách hàng</h3>
        <p class="mt-1 text-sm text-slate-500">Khách hàng sẽ xuất hiện sau khi đăng ký tài khoản.</p>
    </div><?php else: ?><div
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.1em] text-slate-500">
                    <tr>
                        <th class="px-4 py-4">Khách hàng</th>
                        <th class="px-4 py-4">Liên hệ</th>
                        <th class="px-4 py-4">Đơn hàng</th>
                        <th class="px-4 py-4">Đã chi tiêu</th>
                        <th class="px-4 py-4">Ví</th>
                        <th class="px-4 py-4">Trạng thái</th>
                        <th class="px-4 py-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100"><?php foreach (
    $customers
    as $customer
): ?><tr class="align-top text-slate-700 transition hover:bg-blue-50/50">
                        <td class="px-4 py-4"><strong class="block text-slate-900"><?= ViewHelper::escape(
    $customer["name"],
) ?></strong><small class="mt-1 block text-xs text-slate-500">#<?= (int) $customer[
    "id"
] ?> · <?= ViewHelper::escape(
     ViewHelper::userRole((string) $customer["role"]),
 ) ?></small></td>
                        <td class="px-4 py-4"><span class="break-all text-slate-800"><?= ViewHelper::escape(
    $customer["email"],
) ?></span><small class="mt-1 block text-xs text-slate-500"><?= ViewHelper::escape(
    $customer["phone"] ?? "Chưa cập nhật",
) ?></small></td>
                        <td class="px-4 py-4"><?= (int) $customer[
    "order_count"
] ?></td>
                        <td class="px-4 py-4 font-semibold text-slate-950"><?= ViewHelper::money(
    (int) $customer["total_spent"],
) ?></td>
                        <td class="px-4 py-4"><?= ViewHelper::money(
    (int) $customer["wallet_balance"],
) ?></td>
                        <td class="px-4 py-4"><?php if (
    (int) $customer["purchase_blocked"] === 1
): ?><span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">Đã khóa
                                mua</span><?php else: ?><span
                                class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Đang
                                hoạt động</span><?php endif; ?></td>
                        <td class="px-4 py-4"><a
                                class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
                                href="/admin/customers/<?= (int) $customer[
     "id"
 ] ?>"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">manage_accounts</span>Quản lý</a></td>
                    </tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </div><?php endif; ?>
</div>