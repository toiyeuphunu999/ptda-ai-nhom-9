<?php $activeInfoPage = "terms";
$infoEyebrow = "Thông tin pháp lý";
$infoHeading = "Điều khoản sử dụng";
$infoLead =
    "Các nguyên tắc cơ bản khi sử dụng website, tài khoản và dịch vụ mua sách tại BookFlower.";
require dirname(__DIR__) . "/partials/info_header.php";
$section =
    "scroll-mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7";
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
        <div id="pham-vi" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">1. Phạm vi sử dụng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Bằng việc sử dụng website BookFlower, bạn đồng ý với các
                điều khoản hiển thị trên trang này. Nếu không đồng ý, vui lòng không tiếp tục sử dụng chức năng đặt hàng
                hoặc tài khoản.</p>
        </div>
        <div id="tai-khoan" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">2. Tài khoản khách hàng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Thông tin đăng ký cần chính xác và được bảo mật. Bạn chịu
                trách nhiệm với hoạt động phát sinh từ tài khoản của mình, trừ trường hợp đã thông báo về việc truy cập
                trái phép.</p>
        </div>
        <div id="don-hang" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">3. Đơn hàng và giá bán</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Đơn hàng được xử lý theo thông tin sản phẩm, giá và tồn kho
                hiển thị tại thời điểm đặt. BookFlower có thể liên hệ để xác nhận lại khi thông tin đơn chưa đầy đủ hoặc
                sản phẩm không còn khả dụng.</p>
        </div>
        <div id="so-huu" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">4. Nội dung website</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Nội dung, giao diện và tài liệu trên website được sử dụng
                cho mục đích giới thiệu và bán sách của BookFlower. Không tự ý sao chép hoặc sử dụng lại nội dung theo
                cách gây nhầm lẫn về chủ sở hữu.</p>
        </div>
        <div id="thay-doi" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">5. Thay đổi điều khoản</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">BookFlower có thể cập nhật điều khoản khi chức năng hoặc
                chính sách vận hành thay đổi. Phiên bản mới sẽ được đăng trên trang này cùng thời điểm cập nhật.</p>
        </div>
    </div>
</section>