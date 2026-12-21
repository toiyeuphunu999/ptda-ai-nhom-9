<?php $activeInfoPage = "faq";
$infoEyebrow = "Hỗ trợ khách hàng";
$infoHeading = "Câu hỏi thường gặp";
$infoLead =
    "Những câu trả lời ngắn gọn cho các bước chọn sách, đặt hàng, thanh toán và quản lý tài khoản.";
require dirname(__DIR__) . "/partials/info_header.php";
?>
<section
    class="mx-auto grid max-w-[1240px] gap-6 px-4 pb-16 sm:px-6 lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-8 lg:px-8">
    <?php require dirname(__DIR__) . "/partials/info_nav.php"; ?>
    <div class="min-w-0">
        <div id="faq-start"
            class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm shadow-slate-200/60 sm:p-7">
            <p
                class="mb-6 rounded-xl border-l-4 border-orange-700 bg-orange-50 px-4 py-3.5 text-sm leading-6 text-orange-950">
                Bạn có thể mở nhiều câu hỏi cùng lúc. Nếu chưa tìm thấy câu trả lời, <a
                    class="font-semibold underline decoration-orange-300 underline-offset-4 hover:text-orange-700"
                    href="/contact">liên hệ nhà sách</a> để được hỗ trợ.</p>
            <div class="overflow-hidden rounded-xl border border-slate-200">
                <?php
            $questions = [
                [
                    "BookFlower đang bán những loại sách nào?",
                    "BookFlower cung cấp sách văn học, kinh tế, kỹ năng sống, công nghệ thông tin, truyện tranh, thiếu nhi, ngoại ngữ và sách giáo khoa. Bạn có thể dùng danh mục hoặc ô tìm kiếm để tìm sách nhanh hơn.",
                ],
                [
                    "Làm thế nào để tìm một cuốn sách?",
                    "Bạn có thể tìm theo tên sách hoặc tác giả tại ô tìm kiếm. Trang sách còn hỗ trợ lọc theo danh mục, khoảng giá và sắp xếp theo giá hoặc sách mới nhất.",
                ],
                [
                    "BookFlower hỗ trợ những phương thức thanh toán nào?",
                    "Hiện website hỗ trợ thanh toán khi nhận hàng (COD). Nếu hệ thống hiển thị lựa chọn thanh toán online, giao dịch sẽ được xác nhận theo trạng thái từ cổng thanh toán.",
                ],
                [
                    "Tôi có thể theo dõi đơn hàng ở đâu?",
                    "Sau khi đăng nhập, mở mục Lịch sử đơn hàng để xem mã đơn, sản phẩm, tổng tiền và trạng thái xử lý.",
                ],
                [
                    "Tôi có thể hủy đơn hàng không?",
                    "Bạn có thể gửi yêu cầu hủy khi đơn chưa chuyển sang trạng thái giao hàng hoặc hoàn tất. Nếu không còn nút hủy, hãy liên hệ nhà sách để kiểm tra tình trạng đơn.",
                ],
                [
                    "Tôi phải làm gì nếu chưa nhận được email xác thực?",
                    "Kiểm tra Spam hoặc Quảng cáo trước. Nếu vẫn chưa thấy, vào trang Đăng nhập, nhập email tại mục gửi lại email xác thực và thử lại sau ít phút.",
                ],
                [
                    "Tôi quên mật khẩu thì làm thế nào?",
                    "Mở trang Quên mật khẩu, nhập email đã đăng ký và mở liên kết đặt lại mật khẩu được gửi về hộp thư. Liên kết có hiệu lực trong 60 phút và chỉ dùng một lần.",
                ],
                [
                    "Làm thế nào để liên hệ với BookFlower?",
                    "Bạn có thể mở trang Liên hệ để gửi yêu cầu hỗ trợ. Khi liên hệ về đơn hàng, hãy cung cấp mã đơn để nhà sách kiểm tra nhanh hơn.",
                ],
            ];
            foreach ($questions as $index => [$question, $answer]):
                $id = "faq-panel-" . ($index + 1); ?>
                <div class="border-b border-slate-200 last:border-b-0">
                    <h2><button
                            class="flex min-h-16 w-full items-center justify-between gap-4 px-4 py-4 text-left text-sm font-semibold text-slate-900 transition hover:bg-slate-50 hover:text-blue-900 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-blue-100 sm:px-5"
                            type="button" aria-expanded="false" aria-controls="<?= $id ?>" data-accordion-trigger><?= htmlspecialchars(
    $question,
    ENT_QUOTES,
    "UTF-8",
) ?><span class="material-symbols-outlined shrink-0 text-slate-500 transition-transform"
                                aria-hidden="true">expand_more</span></button></h2>
                    <div id="<?= $id ?>" class="hidden" data-accordion-panel inert>
                        <div class="px-4 pb-5 text-sm leading-7 text-slate-600 sm:px-5">
                            <p><?= htmlspecialchars(
    $answer,
    ENT_QUOTES,
    "UTF-8",
) ?></p>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
            ?>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3"><a
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-orange-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-orange-800 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-orange-100"
                href="/books">Khám phá sách<span class="material-symbols-outlined text-[18px]"
                    aria-hidden="true">arrow_forward</span></a><a
                class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 transition hover:border-blue-300 hover:bg-blue-50 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100"
                href="/contact">Liên hệ nhà sách</a></div>
    </div>
</section>