<?php $activeInfoPage = "shipping";
$infoEyebrow = "Chính sách mua sắm";
$infoHeading = "Vận chuyển";
$infoLead =
    "Thông tin về phí vận chuyển, thời gian giao hàng và cách xử lý khi kiện hàng có bất thường.";
require dirname(__DIR__) . "/partials/info_header.php";
$section =
    "scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7";
$button =
    "inline-flex min-h-11 items-center justify-center rounded-xl bg-orange-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-800";
?>
<section class="mx-auto grid max-w-[1240px] gap-6 px-4 pb-16 sm:px-6 lg:grid-cols-[220px_minmax(0,1fr)] lg:px-8">
    <div class="lg:sticky lg:top-24"><?php require dirname(
    __DIR__,
) .
    "/partials/info_nav.php"; ?></div>
    <div class="min-w-0 space-y-5">
        <p class="text-xs text-slate-500">Cập nhật lần cuối: <?= date(
    "d/m/Y",
) ?></p>
        <div id="phi-van-chuyen" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Phí vận chuyển</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Phí vận chuyển được hiển thị tại bước thanh toán và có thể
                thay đổi theo khu vực, giá trị đơn hàng hoặc chương trình vận chuyển đang áp dụng.</p>
            <p class="mt-3 text-sm leading-7 text-slate-600">Website hiện hiển thị ưu đãi miễn phí vận chuyển từ
                250.000₫ khi điều kiện của chương trình được đáp ứng.</p>
        </div>
        <div id="thoi-gian" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Thời gian xử lý và giao hàng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Đơn hàng được tiếp nhận sau khi thông tin đặt hàng được ghi
                nhận. Thời gian giao thực tế phụ thuộc vào địa chỉ nhận hàng, đơn vị vận chuyển, ngày nghỉ và tình trạng
                sản phẩm.</p>
            <p class="mt-3 text-sm leading-7 text-slate-600">Nếu đơn hàng có dấu hiệu chậm hơn dự kiến, vui lòng liên hệ
                và cung cấp mã đơn để được kiểm tra.</p>
        </div>
        <div id="kiem-tra" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Kiểm tra khi nhận hàng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Bạn nên kiểm tra số lượng, tên sách và tình trạng bề ngoài
                của kiện hàng khi nhận. Nếu có bất thường, hãy ghi nhận với đơn vị giao hàng và liên hệ BookFlower sớm
                nhất.</p>
        </div>
        <div id="ho-tro" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Cần hỗ trợ vận chuyển?</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Gửi mã đơn, số điện thoại đặt hàng và mô tả vấn đề qua
                trang Liên hệ.</p><a class="<?= $button ?> mt-5" href="/contact">Liên hệ hỗ trợ</a>
        </div>
    </div>
</section>