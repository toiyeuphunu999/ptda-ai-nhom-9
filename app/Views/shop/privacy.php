<?php $activeInfoPage = "privacy";
$infoEyebrow = "Thông tin pháp lý";
$infoHeading = "Chính sách bảo mật";
$infoLead =
    "Cách BookFlower sử dụng và bảo vệ thông tin cần thiết cho tài khoản, đơn hàng và hỗ trợ khách hàng.";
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
        <div id="du-lieu" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">1. Dữ liệu được thu thập</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">BookFlower có thể cần họ tên, email, số điện thoại, địa chỉ
                nhận hàng và thông tin đơn hàng để tạo tài khoản, xử lý giao hàng và hỗ trợ sau mua.</p>
        </div>
        <div id="su-dung" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">2. Cách sử dụng dữ liệu</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Dữ liệu được dùng để xác thực tài khoản, xử lý đơn, cập
                nhật trạng thái, hỗ trợ khách hàng và cải thiện trải nghiệm sử dụng website.</p>
            <p class="mt-3 text-sm leading-7 text-slate-600">Mật khẩu được lưu dưới dạng hash; thông tin nhạy cảm của
                các kết nối hệ thống được bảo vệ theo cấu hình ứng dụng.</p>
        </div>
        <div id="chia-se" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">3. Chia sẻ dữ liệu</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">BookFlower chỉ chia sẻ thông tin cần thiết với đơn vị vận
                chuyển hoặc nhà cung cấp thanh toán khi việc đó phục vụ trực tiếp cho đơn hàng. BookFlower không bán
                thông tin cá nhân của khách hàng.</p>
        </div>
        <div id="quyen" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">4. Quyền của khách hàng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Bạn có thể yêu cầu kiểm tra, cập nhật hoặc hỗ trợ đối với
                thông tin tài khoản của mình bằng cách liên hệ nhà sách.</p>
        </div>
    </div>
</section>