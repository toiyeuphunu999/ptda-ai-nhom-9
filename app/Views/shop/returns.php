<?php $activeInfoPage = "returns";
$infoEyebrow = "Chính sách mua sắm";
$infoHeading = "Đổi trả & hoàn tiền";
$infoLead =
    "Các bước cần biết khi sản phẩm bị lỗi, giao sai hoặc đơn hàng cần được hỗ trợ sau khi nhận.";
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
        <div id="dieu-kien" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Điều kiện đổi trả</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">BookFlower tiếp nhận yêu cầu khi sách bị hư hỏng do vận
                chuyển, giao sai sản phẩm hoặc sản phẩm không đúng với đơn hàng đã xác nhận.</p>
            <p class="mt-3 text-sm leading-7 text-slate-600">Sách cần còn đủ phụ kiện, quà tặng đi kèm nếu có và không
                có dấu hiệu đã qua sử dụng ngoài lỗi cần phản ánh.</p>
        </div>
        <div id="thoi-han" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Thời hạn phản hồi</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Vui lòng liên hệ ngay khi phát hiện vấn đề, tốt nhất trong
                vòng 48 giờ kể từ lúc nhận hàng. Hãy gửi kèm mã đơn và hình ảnh tình trạng sản phẩm.</p>
        </div>
        <div id="xu-ly" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Cách xử lý</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm leading-7 text-slate-600">
                <li>Gửi yêu cầu qua trang Liên hệ.</li>
                <li>Nhà sách kiểm tra thông tin đơn và tình trạng sản phẩm.</li>
                <li>Hai bên thống nhất phương án đổi sản phẩm hoặc hoàn tiền nếu đủ điều kiện.</li>
            </ol>
        </div>
        <div id="khong-ap-dung" class="<?= $section ?>">
            <h2 class="text-xl font-bold text-slate-950">Trường hợp không áp dụng</h2>
            <p class="mt-3 text-sm leading-7 text-slate-600">Yêu cầu có thể không được chấp nhận nếu sản phẩm hư hỏng do
                bảo quản hoặc sử dụng không đúng cách, thiếu bằng chứng cần thiết hoặc đã quá thời hạn hỗ trợ.</p>
            <p
                class="mt-5 rounded-xl border-l-4 border-orange-500 bg-orange-50 px-4 py-3 text-sm leading-6 text-orange-900">
                Nội dung này là chính sách vận hành của đồ án và cần được rà soát lại trước khi áp dụng cho hoạt động
                kinh doanh thực tế.</p>
        </div>
    </div>
</section>