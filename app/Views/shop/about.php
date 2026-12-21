<main class="mx-auto max-w-[1240px] px-4 pb-16 sm:px-6 lg:px-8">
    <section class="grid gap-8 py-12 lg:grid-cols-[1.15fr_.85fr] lg:items-end lg:py-20">
        <div>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Về BookFlower</p>
            <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-slate-950 sm:text-6xl">Một góc nhỏ cho người
                thích đọc</h1>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-600">BookFlower giúp bạn tìm đúng cuốn sách cho nhịp
                đọc của mình, từ văn học, kỹ năng sống đến công nghệ và ngoại ngữ.</p><a
                class="mt-8 inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-100"
                href="/books">Khám phá sách<span class="material-symbols-outlined text-[18px]"
                    aria-hidden="true">arrow_forward</span></a>
        </div>
        <div class="rounded-3xl bg-blue-950 p-7 text-white shadow-xl shadow-blue-950/20 sm:p-9"><span
                class="material-symbols-outlined text-4xl text-orange-300" aria-hidden="true">auto_stories</span>
            <p class="mt-8 text-2xl font-bold leading-tight">Chọn sách rõ ràng, mua sắm nhẹ nhàng.</p>
            <p class="mt-4 text-sm leading-7 text-blue-100">Thông tin sách, giá bán, tồn kho và trạng thái đơn hàng được
                trình bày để bạn luôn chủ động.</p>
        </div>
    </section>
    <section class="grid gap-6 border-t border-slate-200 py-12 lg:grid-cols-[1.1fr_.9fr] lg:gap-12">
        <div>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Câu chuyện của chúng tôi</p>
            <h2 class="text-3xl font-bold tracking-tight text-slate-950">Không gian đọc trực tuyến gọn gàng</h2>
            <p class="mt-5 text-sm leading-7 text-slate-600">Mỗi tựa sách có thông tin về tác giả, giá bán, mô tả và tồn
                kho để bạn dễ cân nhắc trước khi đặt hàng.</p>
            <p class="mt-4 text-sm leading-7 text-slate-600">Bạn có thể tìm kiếm theo tên sách hoặc tác giả, lọc theo
                danh mục và khoảng giá, thêm sách vào giỏ rồi theo dõi trạng thái đơn hàng trong tài khoản cá nhân.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Cam kết phục vụ</p>
            <h2 class="text-xl font-bold text-slate-950">Thông tin minh bạch</h2>
            <ul class="mt-5 space-y-4 text-sm leading-6 text-slate-600">
                <li class="flex gap-3"><span class="material-symbols-outlined text-orange-700"
                        aria-hidden="true">check_circle</span>Giá bán và tồn kho được cập nhật từ hệ thống.</li>
                <li class="flex gap-3"><span class="material-symbols-outlined text-orange-700"
                        aria-hidden="true">check_circle</span>Thanh toán khi nhận hàng (COD).</li>
                <li class="flex gap-3"><span class="material-symbols-outlined text-orange-700"
                        aria-hidden="true">check_circle</span>Đơn hàng được theo dõi đến khi hoàn tất.</li>
            </ul>
        </div>
    </section>
    <section class="border-t border-slate-200 py-12">
        <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Điều BookFlower ưu tiên</p>
        <h2 class="text-3xl font-bold tracking-tight text-slate-950">Ba giá trị trong từng đơn hàng</h2>
        <div class="mt-7 grid gap-4 md:grid-cols-3"><?php foreach (
        [
            [
                "Dễ tìm",
                "Danh mục rõ ràng, tìm kiếm nhanh và bộ lọc giúp bạn tiết kiệm thời gian chọn sách.",
                "search",
            ],
            [
                "Dễ chọn",
                "Thông tin sách được trình bày ngắn gọn, dễ đọc và có đánh giá từ khách hàng đã mua.",
                "tune",
            ],
            [
                "Dễ theo dõi",
                "Lịch sử đơn hàng hiển thị sản phẩm đã mua, tổng tiền và trạng thái giao hàng.",
                "visibility",
            ],
        ]
        as $value
    ): ?><article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><span
                    class="material-symbols-outlined text-3xl text-blue-800" aria-hidden="true"><?= $value[2] ?></span>
                <h3 class="mt-5 text-lg font-bold text-slate-950"><?= $value[0] ?></h3>
                <p class="mt-2 text-sm leading-6 text-slate-600"><?= $value[1] ?></p>
            </article><?php endforeach; ?></div>
    </section>
    <section
        class="flex flex-col gap-6 rounded-3xl bg-slate-100 p-7 sm:p-10 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-orange-700">Mua sách tại BookFlower</p>
            <h2 class="text-3xl font-bold tracking-tight text-slate-950">Bắt đầu từ một cuốn sách</h2>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">Chọn tựa sách bạn quan tâm, kiểm tra thông tin,
                thêm vào giỏ và hoàn tất địa chỉ nhận hàng.</p>
        </div>
        <div class="flex flex-wrap gap-3"><a
                class="inline-flex min-h-11 items-center justify-center rounded-xl bg-orange-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-100"
                href="/books">Xem tất cả sách</a><a
                class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100"
                href="/contact">Liên hệ nhà sách</a></div>
    </section>
</main>