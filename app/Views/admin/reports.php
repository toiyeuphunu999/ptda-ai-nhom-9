<?php
use App\Helpers\ViewHelper;

$reports = $reports ?? [
    "revenue" => 0,
    "orders" => 0,
    "discounts" => 0,
    "payments" => [],
    "daily" => [],
    "books" => [],
    "customers" => [],
    "history" => [],
];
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
?>
<div
    class="section-heading report-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white [&.muted]:max-w-[620px] [&.muted]:mt-2">
    <div>
        <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Kinh doanh</p>
        <h2>Báo cáo &amp; phân tích</h2>
        <p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Số liệu được tổng
            hợp từ đơn hàng, thanh toán và lịch sử khách hàng.</p>
    </div>
    <a class="button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2"
        href="/admin">Về tổng quan</a>
</div>

<div
    class="stats-grid report-stats grid grid-cols-4 gap-3.5 mb-[22px] max-[800px]:grid-cols-2 max-[560px]:gap-2 grid-cols-[repeat(4,minmax(190px,1fr))] max-[1200px]:grid-cols-[repeat(2,minmax(240px,1fr))] max-[640px]:grid-cols-2 gap-5 max-[560px]:gap-3.5 gap-y-6 gap-x-5 items-stretch [&>.stat-card]:h-full [&>.stat-card]:min-h-[122px] mb-[24px]">
    <div
        class="stat-card stat-card-highlight p-[17px] border border-slate-200 bg-white shadow-sm [&_span]:block [&_small]:block [&_span]:text-slate-500 [&_small]:text-slate-500 [&_span]:text-xs [&_small]:text-xs [&_strong]:block [&_strong]:mt-[7px] [&_strong]:text-blue-950 [&_strong]:text-[1.7rem] max-[560px]:p-[12px] max-[560px]:[&_strong]:text-[1.35rem] min-w-0 min-h-28 rounded [&_span]:whitespace-nowrap [&_small]:whitespace-nowrap [&_span]:overflow-hidden [&_small]:overflow-hidden [&_span]:text-ellipsis [&_small]:text-ellipsis [&_strong]:whitespace-nowrap [&_strong]:overflow-hidden [&_strong]:text-ellipsis max-[640px]:min-h-25 max-[640px]:[&_strong]:text-xl">
        <span>Doanh thu ghi nhận</span><strong><?= ViewHelper::money(
        (int) $reports["revenue"],
    ) ?></strong><small>Không tính đơn đã hủy</small></div>
    <div
        class="stat-card p-[17px] border border-slate-200 bg-white shadow-sm [&_span]:block [&_small]:block [&_span]:text-slate-500 [&_small]:text-slate-500 [&_span]:text-xs [&_small]:text-xs [&_strong]:block [&_strong]:mt-[7px] [&_strong]:text-blue-950 [&_strong]:text-[1.7rem] max-[560px]:p-[12px] max-[560px]:[&_strong]:text-[1.35rem] min-w-0 min-h-28 rounded [&_span]:whitespace-nowrap [&_small]:whitespace-nowrap [&_span]:overflow-hidden [&_small]:overflow-hidden [&_span]:text-ellipsis [&_small]:text-ellipsis [&_strong]:whitespace-nowrap [&_strong]:overflow-hidden [&_strong]:text-ellipsis max-[640px]:min-h-25 max-[640px]:[&_strong]:text-xl">
        <span>Đơn có doanh thu</span><strong><?= (int) $reports[
        "orders"
    ] ?></strong><small>Đã xác nhận trở lên</small></div>
    <div
        class="stat-card p-[17px] border border-slate-200 bg-white shadow-sm [&_span]:block [&_small]:block [&_span]:text-slate-500 [&_small]:text-slate-500 [&_span]:text-xs [&_small]:text-xs [&_strong]:block [&_strong]:mt-[7px] [&_strong]:text-blue-950 [&_strong]:text-[1.7rem] max-[560px]:p-[12px] max-[560px]:[&_strong]:text-[1.35rem] min-w-0 min-h-28 rounded [&_span]:whitespace-nowrap [&_small]:whitespace-nowrap [&_span]:overflow-hidden [&_small]:overflow-hidden [&_span]:text-ellipsis [&_small]:text-ellipsis [&_strong]:whitespace-nowrap [&_strong]:overflow-hidden [&_strong]:text-ellipsis max-[640px]:min-h-25 max-[640px]:[&_strong]:text-xl">
        <span>Tổng giảm giá</span><strong><?= ViewHelper::money(
        (int) $reports["discounts"],
    ) ?></strong><small>Từ voucher đã dùng</small></div>
    <div
        class="stat-card p-[17px] border border-slate-200 bg-white shadow-sm [&_span]:block [&_small]:block [&_span]:text-slate-500 [&_small]:text-slate-500 [&_span]:text-xs [&_small]:text-xs [&_strong]:block [&_strong]:mt-[7px] [&_strong]:text-blue-950 [&_strong]:text-[1.7rem] max-[560px]:p-[12px] max-[560px]:[&_strong]:text-[1.35rem] min-w-0 min-h-28 rounded [&_span]:whitespace-nowrap [&_small]:whitespace-nowrap [&_span]:overflow-hidden [&_small]:overflow-hidden [&_span]:text-ellipsis [&_small]:text-ellipsis [&_strong]:whitespace-nowrap [&_strong]:overflow-hidden [&_strong]:text-ellipsis max-[640px]:min-h-25 max-[640px]:[&_strong]:text-xl">
        <span>Khách hàng</span><strong><?= count(
        $reports["customers"],
    ) ?></strong><small>Có phân hạng thường/VIP</small></div>
</div>

<div
    class="report-columns grid grid-cols-2 gap-x-[20px] gap-y-[24px] items-start [&>.report-column:first-child>.admin-panel:nth-child(1)]:[grid-column:1] [&>.report-column:first-child>.admin-panel:nth-child(1)]:[grid-row:1] [&>.report-column:first-child>.admin-panel:nth-child(2)]:[grid-column:2] [&>.report-column:first-child>.admin-panel:nth-child(2)]:[grid-row:1] [&>.report-column:last-child>.admin-panel:nth-child(1)]:[grid-column:1] [&>.report-column:last-child>.admin-panel:nth-child(1)]:[grid-row:2] [&>.report-column:last-child>.admin-panel:nth-child(2)]:[grid-column:2] [&>.report-column:last-child>.admin-panel:nth-child(2)]:[grid-row:2] [&_+.report-customer-panel]:mt-[24px] max-[800px]:grid-cols-1 max-[800px]:[&>.report-column:first-child>.admin-panel:nth-child(1)]:[grid-column:auto] max-[800px]:[&>.report-column:first-child>.admin-panel:nth-child(2)]:[grid-column:auto] max-[800px]:[&>.report-column:last-child>.admin-panel:nth-child(1)]:[grid-column:auto] max-[800px]:[&>.report-column:last-child>.admin-panel:nth-child(2)]:[grid-column:auto] max-[800px]:[&>.report-column:first-child>.admin-panel:nth-child(1)]:[grid-row:auto] max-[800px]:[&>.report-column:first-child>.admin-panel:nth-child(2)]:[grid-row:auto] max-[800px]:[&>.report-column:last-child>.admin-panel:nth-child(1)]:[grid-row:auto] max-[800px]:[&>.report-column:last-child>.admin-panel:nth-child(2)]:[grid-row:auto] [&.admin-panel]:[grid-column:auto!important] [&.admin-panel]:[grid-row:auto!important]">
    <div
        class="report-column contents max-[800px]:grid max-[800px]:gap-6 flex flex-col gap-6 max-[800px]:flex [&>.admin-panel]:h-[auto]">
        <section class="admin-panel border border-slate-200 rounded bg-white p-6 shadow-sm max-w-none min-w-0 mb-1">
            <div
                class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
                <div>
                    <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Thanh
                        toán</p>
                    <h3>Phương thức &amp; trạng thái</h3>
                </div>
            </div>
            <?php if (
            empty($reports["payments"])
        ): ?><p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Chưa có giao
                dịch thanh toán.</p><?php else: ?>
            <div class="table-wrap overflow-x-[auto] border border-slate-200 bg-white">
                <table
                    class="admin-table report-table w-[100%] min-w-[620px] border-collapse [&_th]:p-[13px_15px] [&_td]:p-[13px_15px] [&_th]:border-b border-slate-200 [&_td]:border-b border-slate-200 [&_th]:text-left [&_td]:text-left [&_th]:text-slate-500 [&_th]:text-[11px] [&_th]:tracking-[.05em] [&_th]:uppercase [&_tr:last-child_td]:border-b-0 [&_th]:align-middle [&_td]:align-middle [&_th]:whitespace-nowrap [&_td]:whitespace-nowrap [&_td:first-child]:max-w-[360px] [&_td:first-child]:overflow-hidden [&_td:first-child]:text-ellipsis [&_td_form]:whitespace-nowrap max-[640px]:[&_td:first-child]:max-w-[220px] [&_td_form]:m-0 [&_td_form]:flex [&_td_form]:items-center [&_td_form]:gap-2 [&_td_form]:flex-nowrap [&_select]:min-w-[130px] max-[640px]:min-w-[560px]">
                    <thead>
                        <tr>
                            <th>Phương thức</th>
                            <th>Trạng thái</th>
                            <th>Giao dịch</th>
                            <th>Giá trị</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (
                $reports["payments"]
                as $row
            ): ?><tr>
                            <td><?= ViewHelper::escape(
    $paymentMethods[$row["payment_method"]] ?? $row["payment_method"],
) ?></td>
                            <td><span
                                    class="report-badge report-badge-neutral inline-flex p-[4px_9px] border border-slate-200 rounded-full text-[11px]"><?= ViewHelper::escape(
    $paymentStatuses[$row["payment_status"]] ?? $row["payment_status"],
) ?></span></td>
                            <td><?= (int) $row[
    "transactions"
] ?></td>
                            <td><?= ViewHelper::money(
    (int) $row["amount"],
) ?></td>
                        </tr><?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </section>
        <section class="admin-panel border border-slate-200 rounded bg-white p-6 shadow-sm max-w-none min-w-0 mb-1">
            <div
                class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
                <div>
                    <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Theo dõi
                    </p>
                    <h3>Thay đổi trạng thái gần đây</h3>
                </div>
            </div>
            <?php if (
            empty($reports["history"])
        ): ?><p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Chưa có lịch
                sử xử lý đơn hàng.</p><?php else: ?>
            <div id="report-status-history" class="report-history grid gap-0" data-show-more-list
                data-show-more-step="5"><?php foreach (
                $reports["history"]
                as $row
            ): ?><div
                    class="report-history-row grid grid-cols-[14px_minmax(0,1fr)] gap-3 relative pb-4 [&:not(:last-child)::before]:[content:''] [&:not(:last-child)::before]:absolute [&:not(:last-child)::before]:left-1.5 [&:not(:last-child)::before]:top-3.5 [&:not(:last-child)::before]:bottom-0 [&:not(:last-child)::before]:w-[1px] [&:not(:last-child)::before]:bg-slate-200 [&_strong]:text-[.9rem] [&_p]:my-[3px] [&_p]:text-slate-900 [&_p]:text-[.88rem] [&_small]:text-slate-600 [&_small]:text-[.76rem]">
                    <span
                        class="report-history-dot w-[13px] h-[13px] mt-[3px] border-[3px] border-white rounded-full bg-orange-700 shadow-[0_0_0_1px_#c2410c] z-[1]"></span>
                    <div><strong><?= ViewHelper::escape(
    $row["order_code"],
) ?></strong>
                        <p><?= ViewHelper::escape(
    ViewHelper::orderStatus((string) $row["from_status"]),
) ?> <span class="material-symbols-outlined status-arrow [font-family:'Material_Symbols_Outlined'] font-normal [font-style:normal] text-[1.15em] leading-[1] tracking-[normal] normal-case inline-block whitespace-nowrap [word-wrap:normal] [direction:ltr] [-webkit-font-feature-settings:'liga'] [-webkit-font-smoothing:antialiased] align-middle [font-family:'Material_Symbols_Outlined'!important] [font-variation-settings:'FILL'_0,'wght'_400,'GRAD'_0,'opsz'_24] [font-feature-settings:'liga'] [speak:none] text-base align-[-3px] text-slate-600"
                                aria-hidden="true">arrow_forward</span> <?= ViewHelper::escape(
     ViewHelper::orderStatus((string) $row["to_status"]),
 ) ?></p><small><?= ViewHelper::escape(
    $row["changed_by_name"] ?: "Hệ thống",
) ?> · <?= ViewHelper::escape(
     $row["created_at"],
 ) ?></small>
                    </div>
                </div><?php endforeach; ?></div>
            <button type="button"
                class="button show-more-button inline-flex items-center justify-center gap-1.5 min-h-10 px-4 py-2.5 border border-slate-200 rounded bg-white text-blue-950 font-semibold whitespace-nowrap hover:bg-blue-50 hover:no-underline [&:focus-visible]:outline-2 outline-blue-300 [&:focus-visible]:outline-offset-2"
                data-show-more-target="report-status-history" hidden>Xem thêm thay đổi</button>
            <?php endif; ?>
        </section>
    </div>
    <div
        class="report-column contents max-[800px]:grid max-[800px]:gap-6 flex flex-col gap-6 max-[800px]:flex [&>.admin-panel]:h-[auto]">
        <section class="admin-panel border border-slate-200 rounded bg-white p-6 shadow-sm max-w-none min-w-0 mb-1">
            <div
                class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
                <div>
                    <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Doanh
                        thu</p>
                    <h3>Doanh thu theo ngày</h3>
                </div>
            </div>
            <?php if (
            empty($reports["daily"])
        ): ?><p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Chưa có dữ
                liệu doanh thu.</p><?php else: ?><div
                class="table-wrap overflow-x-[auto] border border-slate-200 bg-white">
                <table
                    class="admin-table report-table w-[100%] min-w-[620px] border-collapse [&_th]:p-[13px_15px] [&_td]:p-[13px_15px] [&_th]:border-b border-slate-200 [&_td]:border-b border-slate-200 [&_th]:text-left [&_td]:text-left [&_th]:text-slate-500 [&_th]:text-[11px] [&_th]:tracking-[.05em] [&_th]:uppercase [&_tr:last-child_td]:border-b-0 [&_th]:align-middle [&_td]:align-middle [&_th]:whitespace-nowrap [&_td]:whitespace-nowrap [&_td:first-child]:max-w-[360px] [&_td:first-child]:overflow-hidden [&_td:first-child]:text-ellipsis [&_td_form]:whitespace-nowrap max-[640px]:[&_td:first-child]:max-w-[220px] [&_td_form]:m-0 [&_td_form]:flex [&_td_form]:items-center [&_td_form]:gap-2 [&_td_form]:flex-nowrap [&_select]:min-w-[130px] max-[640px]:min-w-[560px]">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Đơn</th>
                            <th>Giảm giá</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach (
    $reports["daily"]
    as $row
): ?><tr>
                            <td><?= ViewHelper::escape(
    $row["sale_date"],
) ?></td>
                            <td><?= (int) $row["order_count"] ?></td>
                            <td><?= ViewHelper::money(
    (int) $row["total_discount"],
) ?></td>
                            <td><?= ViewHelper::money(
    (int) $row["net_revenue"],
) ?></td>
                        </tr><?php endforeach; ?></tbody>
                </table>
            </div><?php endif; ?>
        </section>
        <section class="admin-panel border border-slate-200 rounded bg-white p-6 shadow-sm max-w-none min-w-0 mb-1">
            <div
                class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
                <div>
                    <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Sản phẩm
                    </p>
                    <h3>Sách bán chạy</h3>
                </div>
            </div>
            <?php if (
            empty($reports["books"])
        ): ?><p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Chưa có dữ
                liệu bán sách.</p><?php else: ?><div
                class="table-wrap overflow-x-[auto] border border-slate-200 bg-white">
                <table
                    class="admin-table report-table w-[100%] min-w-[620px] border-collapse [&_th]:p-[13px_15px] [&_td]:p-[13px_15px] [&_th]:border-b border-slate-200 [&_td]:border-b border-slate-200 [&_th]:text-left [&_td]:text-left [&_th]:text-slate-500 [&_th]:text-[11px] [&_th]:tracking-[.05em] [&_th]:uppercase [&_tr:last-child_td]:border-b-0 [&_th]:align-middle [&_td]:align-middle [&_th]:whitespace-nowrap [&_td]:whitespace-nowrap [&_td:first-child]:max-w-[360px] [&_td:first-child]:overflow-hidden [&_td:first-child]:text-ellipsis [&_td_form]:whitespace-nowrap max-[640px]:[&_td:first-child]:max-w-[220px] [&_td_form]:m-0 [&_td_form]:flex [&_td_form]:items-center [&_td_form]:gap-2 [&_td_form]:flex-nowrap [&_select]:min-w-[130px] max-[640px]:min-w-[560px]">
                    <thead>
                        <tr>
                            <th>Sách</th>
                            <th>Danh mục</th>
                            <th>Đã bán</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach (
    $reports["books"]
    as $row
): ?><tr>
                            <td><strong><?= ViewHelper::escape(
    $row["book_title"],
) ?></strong><br><small><?= ViewHelper::escape(
    $row["author"],
) ?></small></td>
                            <td><?= ViewHelper::escape(
    $row["category_name"],
) ?></td>
                            <td><?= (int) $row["units_sold"] ?></td>
                            <td><?= ViewHelper::money(
    (int) $row["revenue"],
) ?></td>
                        </tr><?php endforeach; ?></tbody>
                </table>
            </div><?php endif; ?>
        </section>
    </div>
</div>

<section
    class="admin-panel report-customer-panel border border-slate-200 rounded bg-white p-6 shadow-sm max-w-none min-w-0 mb-1 mb-[20px]">
    <div
        class="section-heading flex items-end justify-between gap-4 mb-[18px] pb-3 border-b border-slate-200 [&_h2]:m-0 [&_h2]:text-blue-950 [&>a]:text-orange-600 [&>a]:text-[13px] [&>a]:font-bold [&>a]:whitespace-nowrap [&>a]:py-1.5 [&>a.button]:px-4 py-2.5 [&>a.button]:text-blue-950 [&>a.button]:text-inherit [&>a.button]:tracking-[normal] [&>a.button]:normal-case [&>a.button:hover]:text-blue-950 [&>a.button-primary]:text-white [&>a.button-primary:hover]:text-white">
        <div>
            <p class="eyebrow mb-[7px] text-orange-600 text-[11px] font-bold tracking-[.1em] uppercase">Khách hàng</p>
            <h3>Phân tích khách thường &amp; VIP</h3>
        </div><a href="/admin/customers">Quản lý tài khoản</a>
    </div>
    <?php if (
        empty($reports["customers"])
    ): ?><p class="muted m-0 overflow-hidden text-slate-500 text-xs text-ellipsis whitespace-nowrap">Chưa có dữ liệu
        khách hàng.</p><?php else: ?><div class="table-wrap overflow-x-[auto] border border-slate-200 bg-white">
        <table
            class="admin-table report-table w-[100%] min-w-[620px] border-collapse [&_th]:p-[13px_15px] [&_td]:p-[13px_15px] [&_th]:border-b border-slate-200 [&_td]:border-b border-slate-200 [&_th]:text-left [&_td]:text-left [&_th]:text-slate-500 [&_th]:text-[11px] [&_th]:tracking-[.05em] [&_th]:uppercase [&_tr:last-child_td]:border-b-0 [&_th]:align-middle [&_td]:align-middle [&_th]:whitespace-nowrap [&_td]:whitespace-nowrap [&_td:first-child]:max-w-[360px] [&_td:first-child]:overflow-hidden [&_td:first-child]:text-ellipsis [&_td_form]:whitespace-nowrap max-[640px]:[&_td:first-child]:max-w-[220px] [&_td_form]:m-0 [&_td_form]:flex [&_td_form]:items-center [&_td_form]:gap-2 [&_td_form]:flex-nowrap [&_select]:min-w-[130px] max-[640px]:min-w-[560px]">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Hạng</th>
                    <th>Số đơn</th>
                    <th>Tổng chi tiêu</th>
                    <th>Mua gần nhất</th>
                </tr>
            </thead>
            <tbody><?php foreach (
    $reports["customers"]
    as $row
):

    $tierCode = strtolower(trim((string) ($row["customer_type"] ?? "")));
    $tierName =
        $tierCode === "vip"
            ? "VIP"
            : ($tierCode === "regular"
                ? "Khách hàng thường"
                : ((string) ($row["customer_tier"] ?? "") !== ""
                    ? (string) $row["customer_tier"]
                    : "Chưa xếp hạng"));
    ?><tr>
                    <td><strong><?= ViewHelper::escape(
    $row["name"],
) ?></strong><br><small><?= ViewHelper::escape(
    $row["email"],
) ?></small></td>
                    <td><span class="report-badge <?= $tierCode === "vip"
    ? "report-badge-vip"
    : "report-badge-regular" ?> inline-flex p-[4px_9px] border border-slate-200 rounded-full text-[11px]"><?= ViewHelper::escape(
     $tierName,
 ) ?></span></td>
                    <td><?= (int) $row[
    "order_count"
] ?></td>
                    <td><?= ViewHelper::money(
    (int) $row["total_spent"],
) ?></td>
                    <td><?= ViewHelper::escape(
    $row["last_order_at"] ?: "Chưa có đơn",
) ?></td>
                </tr><?php
endforeach; ?></tbody>
        </table>
    </div><?php endif; ?>
</section>