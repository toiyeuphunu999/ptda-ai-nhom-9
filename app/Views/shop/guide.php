<?php $activeInfoPage = "guide";
$infoEyebrow = "Hỗ trợ khách hàng";
$infoHeading = "Hướng dẫn đặt hàng";
$infoLead =
    "Từ lúc chọn sách đến khi theo dõi đơn hàng, mọi bước đều được trình bày rõ ràng.";
require dirname(__DIR__) . "/partials/info_header.php";
?>
<section
    class="mx-auto grid max-w-[1240px] gap-6 px-4 pb-16 sm:px-6 lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-8 lg:px-8">
    <?php require dirname(__DIR__) . "/partials/info_nav.php"; ?>
    <div class="min-w-0 space-y-5">
        <?php
        $steps = [
            [
                "chon-sach",
                "1. Chọn sách",
                "Duyệt danh mục, tìm theo tên sách hoặc tác giả, sau đó mở trang chi tiết để xem mô tả, giá bán, đánh giá và số lượng tồn kho.",
            ],
            [
                "gio-hang",
                "2. Thêm vào giỏ hàng",
                "Chọn số lượng phù hợp rồi bấm thêm vào giỏ. Bạn có thể cập nhật số lượng hoặc xóa sản phẩm trước khi thanh toán.",
            ],
            [
                "dat-hang",
                "3. Nhập thông tin nhận hàng",
                "Kiểm tra họ tên, số điện thoại và địa chỉ nhận hàng. Thông tin chính xác giúp đơn hàng được xử lý thuận lợi.",
            ],
            [
                "thanh-toan",
                "4. Chọn thanh toán",
                "Chọn COD nếu muốn thanh toán khi nhận hàng. Nếu có lựa chọn thanh toán online, hãy hoàn tất giao dịch theo hướng dẫn và không đóng trang quá sớm.",
            ],
            [
                "theo-doi",
                "5. Theo dõi đơn hàng",
                "Đăng nhập và mở Lịch sử đơn hàng để xem trạng thái. Khi cần hỗ trợ, gửi mã đơn cùng nội dung cần kiểm tra qua trang Liên hệ.",
            ],
        ];
        foreach ($steps as $index => $step): ?>
        <article id="<?= $step[0] ?>"
            class="scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-8">
            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-800"><?= $index +
    1 ?></div>
            <h2 class="text-xl font-bold text-slate-950"><?= $step[1] ?></h2>
            <p class="mt-3 text-sm leading-7 text-slate-600"><?= $step[2] ?></p><?php if (
    $step[0] === "theo-doi"
): ?><div class="mt-6 flex flex-wrap gap-3"><a
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-orange-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-100"
                    href="/books">Bắt đầu chọn sách<span class="material-symbols-outlined text-[18px]"
                        aria-hidden="true">arrow_forward</span></a><a
                    class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100"
                    href="/orders">Xem đơn hàng</a></div><?php endif; ?>
        </article>
        <?php endforeach;
        ?>
    </div>
</section>