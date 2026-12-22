<footer
    class="mt-20 border-t border-[#e7eaf0] bg-[#152238] text-[#dce5f2] [&_h2]:text-white [&_nav_a]:text-[#b9c6d8] [&_nav_a:hover]:text-white">
    <div
        class="mx-auto grid w-[min(1240px,calc(100%-32px))] grid-cols-1 gap-4 border-b border-[#e7eaf0] py-6 sm:grid-cols-2 lg:grid-cols-4 max-[800px]:w-[calc(100%-24px)]">
        <?php
        $trustItems = [
            [
                "local_shipping",
                "Giao hàng tận nơi",
                "Kiểm tra trạng thái trong tài khoản",
            ],
            [
                "verified_user",
                "Thông tin minh bạch",
                "Giá và tồn kho hiển thị rõ ràng",
            ],
            [
                "support_agent",
                "Hỗ trợ khi cần",
                "Gửi yêu cầu qua trang Liên hệ",
            ],
            ["payments", "Thanh toán linh hoạt", "COD và PayOS/VietQR"],
        ];
        foreach ($trustItems as [$icon, $title, $description]): ?>
        <div class="flex gap-3 rounded-xl bg-[#f8fafc] p-4"><span
                class="material-symbols-outlined text-2xl text-[#c2410c]" aria-hidden="true"><?= $icon ?></span>
            <div><strong class="block text-sm font-semibold text-[#1e3a5f]"><?= $title ?></strong><small
                    class="mt-1 block text-xs leading-5 text-[#64748b]"><?= $description ?></small></div>
        </div>
        <?php endforeach;
        ?>
    </div>
    <div
        class="mx-auto grid w-[min(1280px,calc(100%-40px))] grid-cols-1 gap-10 py-12 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_1fr] max-[800px]:w-[calc(100%-28px)]">
        <div>
            <a class="text-lg font-bold tracking-[.08em] text-white no-underline" href="/">BOOKFLOWER<small
                    class="mt-1 block text-[10px] font-medium tracking-[.18em] text-[#9eacc0]">NHÀ SÁCH TRỰC
                    TUYẾN</small></a>
            <p class="mt-4 max-w-sm text-sm leading-6 text-[#9eacc0]">Góc đọc sách được chọn lọc cho những ngày cần một
                khoảng lặng.</p>
            <p class="mt-5 text-base font-medium leading-6 text-white">Chọn sách rõ ràng, đọc sách nhẹ nhàng.</p>
        </div>
        <div>
            <h2 class="mb-4 text-xs font-bold uppercase tracking-[.14em] text-[#1e3a5f]">Khám phá</h2>
            <nav class="grid gap-1 text-sm" aria-label="Khám phá"><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/books">Tất cả sách</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/categories/van-hoc">Văn học</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/categories/kinh-te">Kinh tế</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/categories/cong-nghe-thong-tin">Công nghệ thông tin</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/search">Tìm kiếm sách</a></nav>
        </div>
        <div>
            <h2 class="mb-4 text-xs font-bold uppercase tracking-[.14em] text-[#1e3a5f]">Hỗ trợ khách hàng</h2>
            <nav class="grid gap-1 text-sm" aria-label="Hỗ trợ khách hàng"><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/faq">Câu hỏi thường gặp</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/guide">Hướng dẫn đặt hàng</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/shipping">Vận chuyển</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/returns">Đổi trả &amp; hoàn tiền</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/contact">Liên hệ nhà sách</a></nav>
        </div>
        <div>
            <h2 class="mb-4 text-xs font-bold uppercase tracking-[.14em] text-[#1e3a5f]">BookFlower</h2>
            <nav class="grid gap-1 text-sm" aria-label="Thông tin BookFlower"><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/about">Về BookFlower</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/privacy">Chính sách bảo mật</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/terms">Điều khoản sử dụng</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/account">Tài khoản của tôi</a><a
                    class="inline-flex min-h-11 items-center text-[#64748b] no-underline transition hover:text-[#c2410c]"
                    href="/orders">Lịch sử đơn hàng</a></nav>
        </div>
    </div>
    <div class="border-t border-[#2a3a52]">
        <div
            class="mx-auto flex w-[min(1280px,calc(100%-40px))] flex-col gap-2 py-4 text-xs text-[#9eacc0] sm:flex-row sm:items-center sm:justify-between max-[800px]:w-[calc(100%-28px)]">
            <span>© <?= date(
        "Y",
    ) ?> Nhà sách BookFlower</span><span>Website bán sách trực tuyến</span><span><a class="hover:text-white"
                    href="/privacy">Bảo mật</a> · <a class="hover:text-white" href="/terms">Điều khoản</a></span></div>
    </div>
</footer>