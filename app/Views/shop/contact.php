<?php $field =
    "mt-2 block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
$button =
    "inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <header class="border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Liên hệ</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Gửi lời nhắn cho nhà sách</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Vui lòng điền thông tin để chuẩn bị yêu cầu liên hệ
            của bạn.</p>
    </header>
    <section class="mx-auto mt-7 max-w-2xl">
        <form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <div class="mb-6 flex items-center gap-3"><span
                    class="flex size-11 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                        class="material-symbols-outlined" aria-hidden="true">mail</span></span>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Hỗ trợ</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-950">Thông tin liên hệ</h2>
                </div>
            </div>
            <div class="grid gap-5"><label for="contact-name" class="text-sm font-semibold text-slate-800">Họ và
                    tên<input class="<?= $field ?>" id="contact-name" type="text"></label><label for="contact-email"
                    class="text-sm font-semibold text-slate-800">Email<input class="<?= $field ?>" id="contact-email"
                        type="email"></label><label for="message" class="text-sm font-semibold text-slate-800">Nội
                    dung<textarea class="<?= $field ?> min-h-32 resize-y" id="message"
                        rows="5"></textarea></label><button class="<?= $button ?> w-fit bg-slate-300 text-slate-600"
                    type="button" disabled><span class="material-symbols-outlined text-[19px]"
                        aria-hidden="true">send</span>Gửi lời nhắn</button>
                <p class="text-xs leading-5 text-slate-500">Kênh gửi liên hệ trực tuyến đang được hoàn thiện.</p>
            </div>
        </form>
    </section>
</div>