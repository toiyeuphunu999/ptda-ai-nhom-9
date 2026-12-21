<?php use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
$field =
    "block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8"><?php require dirname(
    __DIR__,
) .
    "/partials/breadcrumbs.php"; ?><header class="mt-6 border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Tìm kiếm</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Kết quả tìm kiếm</h1>
        <form class="mt-6 flex flex-col gap-3 sm:flex-row" action="/search" method="get"><label class="sr-only"
                for="search-page">Từ khóa</label><input class="<?= $field ?> flex-1" id="search-page" type="search"
                name="q" value="<?= ViewHelper::escape(
     $query,
 ) ?>" placeholder="Nhập tên sách hoặc tác giả"><button
                class="<?= $button ?> bg-orange-700 text-white hover:bg-orange-800" type="submit"><span
                    class="material-symbols-outlined text-[19px]" aria-hidden="true">search</span>Tìm sách</button>
        </form><?php if (
     $query
 ): ?><p class="mt-4 text-sm text-slate-500">Có <strong class="text-slate-900"><?= count(
    $books,
) ?></strong> kết quả cho “<?= ViewHelper::escape(
    $query,
) ?>”.</p><?php endif; ?>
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
                    class="material-symbols-outlined" aria-hidden="true">search_off</span></span>
            <h2 class="mt-4 text-xl font-bold text-slate-950">Không tìm thấy sách</h2>
            <p class="mt-2 text-sm text-slate-500">Thử tìm bằng tên sách hoặc tên tác giả khác.</p><a href="/books"
                class="<?= $button ?> mt-5 bg-orange-700 text-white hover:bg-orange-800">Xem tất cả sách</a>
        </div><?php endif; ?></section>
</div>