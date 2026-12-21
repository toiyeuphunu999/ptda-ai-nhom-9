<?php use App\Helpers\ViewHelper; ?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8"><?php require dirname(
    __DIR__,
) .
    "/partials/breadcrumbs.php"; ?><header class="mt-6 border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Danh mục</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950"><?= ViewHelper::escape(
    $category["name"] ?? "Danh mục",
) ?></h1>
        <p class="mt-2 text-sm text-slate-500">Các tựa sách thuộc danh mục này.</p>
    </header>
    <section class="mt-7"><?php if (
    $books
): ?><div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"><?php foreach (
    $books
    as $book
):
    require dirname(__DIR__) . "/partials/book_card.php";
endforeach; ?></div><?php else: ?><div
            class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm"><span
                class="mx-auto flex size-12 items-center justify-center rounded-xl bg-slate-100 text-slate-500"><span
                    class="material-symbols-outlined" aria-hidden="true">menu_book</span></span>
            <h2 class="mt-4 text-xl font-bold text-slate-950">Chưa có sách trong danh mục</h2>
            <p class="mt-2 text-sm text-slate-500">Danh mục này hiện chưa có sản phẩm.</p>
        </div><?php endif; ?></section>
</div>