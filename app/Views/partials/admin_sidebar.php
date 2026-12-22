<?php
$adminPath =
    parse_url($_SERVER["REQUEST_URI"] ?? "/admin", PHP_URL_PATH) ?: "/admin";
$adminLinks = [
    ["/admin", "dashboard", "Tổng quan"],
    ["/admin/reports", "analytics", "Báo cáo & phân tích"],
    ["/admin/books", "menu_book", "Sách"],
    ["/admin/categories", "category", "Danh mục"],
    ["/admin/orders", "receipt_long", "Đơn hàng"],
    ["/admin/payments", "payments", "Thanh toán"],
    ["/admin/vouchers", "sell", "Mã giảm giá"],
    ["/admin/customers", "group", "Khách hàng"],
    ["/admin/settings", "settings", "Cài đặt hệ thống"],
];
?>
<aside id="admin-nav" data-drawer data-admin-sidebar data-collapsed="false"
    class="fixed inset-y-0 left-0 z-50 hidden h-screen min-h-screen w-[248px] min-w-0 flex-col overflow-hidden bg-[#152238] px-3 py-5 text-slate-200 shadow-2xl transition-[width] duration-500 lg:sticky lg:inset-y-auto lg:top-0 lg:flex lg:h-auto lg:self-stretch lg:shadow-none data-[collapsed=true]:lg:w-16 [&.is-open]:flex max-lg:w-[min(300px,86vw)] max-lg:overflow-y-auto max-lg:px-5 max-lg:py-6"
    aria-label="Điều hướng quản trị">
    <div class="mb-7 flex h-10 items-center gap-2.5 pl-2"><a
            class="grid size-8 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-orange-700 to-orange-400 text-white shadow-lg shadow-orange-950/30"
            href="/admin" aria-label="BookFlower quản trị"><span class="material-symbols-outlined text-[20px]"
                aria-hidden="true">home</span></a><b
            class="admin-sidebar-label whitespace-nowrap text-[15px] font-extrabold tracking-wide text-white transition duration-300">BOOKFLOWER</b>
    </div>
    <nav class="min-w-0" aria-label="Điều hướng quản trị">
        <ul class="grid min-w-0 gap-1">
            <?php foreach ($adminLinks as [$href, $icon, $label]):
            $isCurrent =
                $adminPath === $href ||
                ($href !== "/admin" &&
                    str_starts_with($adminPath, $href . "/")); ?>
            <li><a class="admin-sidebar-link relative flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-semibold text-slate-400 transition hover:bg-white/5 hover:text-white aria-[current=page]:bg-[#20314b] aria-[current=page]:text-white lg:data-[collapsed=true]:justify-center lg:data-[collapsed=true]:gap-0 lg:data-[collapsed=true]:px-0"
                    href="<?= $href ?>" <?= $isCurrent
    ? 'aria-current="page"'
    : "" ?> title="<?= htmlspecialchars(
     $label,
     ENT_QUOTES,
     "UTF-8",
 ) ?>"><span class="material-symbols-outlined shrink-0 text-[20px] transition-transform active:scale-90 aria-[current=page]:text-orange-400"
                        aria-hidden="true"><?= $icon ?></span><span
                        class="admin-sidebar-label min-w-0 truncate whitespace-nowrap transition duration-300 lg:data-[collapsed=true]:pointer-events-none lg:data-[collapsed=true]:w-0 lg:data-[collapsed=true]:-translate-x-2 lg:data-[collapsed=true]:opacity-0"><?= $label ?></span><?php if (
    $href === "/admin/orders"
): ?><span class="absolute right-2 top-3 grid min-w-[18px] place-items-center rounded-full bg-orange-400 px-1 text-[10px] font-extrabold leading-[18px] text-[#152238] shadow-[0_0_0_2px_#152238]"
                        aria-label="Đơn hàng">!</span><?php endif; ?></a></li>
            <?php
        endforeach; ?>
        </ul>
    </nav>
    <button
        class="admin-sidebar-toggle absolute right-2 top-7 z-10 grid size-7 place-items-center rounded-full bg-white text-slate-600 shadow-md ring-1 ring-slate-200 transition hover:scale-105 hover:text-[#152238] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400 max-lg:hidden"
        type="button" aria-expanded="true" aria-controls="admin-nav" aria-label="Thu gọn thanh bên"
        data-admin-sidebar-toggle><span class="material-symbols-outlined text-[17px] transition-transform"
            aria-hidden="true">chevron_left</span></button>
    <a class="admin-sidebar-footer mt-auto flex min-h-11 items-center gap-3 border-t border-[#38536d] px-3 pt-4 text-[13px] font-semibold text-slate-200 transition hover:text-white"
        href="/" title="Về cửa hàng"><span class="material-symbols-outlined shrink-0 text-[20px]"
            aria-hidden="true">arrow_back</span><span
            class="admin-sidebar-label whitespace-nowrap transition duration-300">Về cửa hàng</span></a>
</aside>