<?php use App\Core\Csrf;
use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="mx-auto max-w-[1240px] px-4 pb-16 pt-8 sm:px-6 lg:px-8"><?php require dirname(
    __DIR__,
) .
    "/partials/breadcrumbs.php"; ?><header class="mt-6 border-b border-slate-200 pb-7">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Tài khoản</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Sách yêu thích</h1>
        <p class="mt-2 text-sm text-slate-500">Lưu lại những cuốn sách bạn muốn xem hoặc mua sau.</p>
    </header>
    <section class="mt-7"><?php if (
    empty($books)
): ?><div class="mx-auto max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12"><span
                class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-orange-50 text-orange-700"><span
                    class="material-symbols-outlined text-[28px]" aria-hidden="true">favorite_border</span></span>
            <h2 class="mt-5 text-2xl font-bold text-slate-950">Danh sách đang trống</h2>
            <p class="mt-2 text-sm text-slate-500">Bạn chưa lưu cuốn sách nào vào danh sách yêu thích.</p><a
                class="<?= $button ?> mt-6 bg-orange-700 text-white hover:bg-orange-800" href="/books"><span
                    class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>Khám phá sách</a>
        </div><?php else: ?><div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"><?php foreach (
    $books
    as $book
): ?><article
                class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm shadow-slate-200/60 transition hover:-translate-y-0.5 hover:shadow-md max-[560px]:p-2.5">
                <a class="overflow-hidden rounded-xl bg-blue-50" href="/books/<?= ViewHelper::escape(
    $book["slug"],
) ?>">
                    <div class="aspect-[2/3]"><img class="size-full object-cover" src="<?= ViewHelper::escape(
    ViewHelper::bookImage($book),
) ?>" alt="Bìa sách <?= ViewHelper::escape(
    $book["title"],
) ?>" loading="lazy"></div>
                </a>
                <div class="flex flex-1 flex-col pt-3">
                    <h3 class="line-clamp-2 min-h-[2.9em] text-sm font-semibold leading-5 text-slate-900"><a
                            class="transition-colors hover:text-orange-700" title="<?= ViewHelper::escape(
    $book["title"],
) ?>" href="/books/<?= ViewHelper::escape(
    $book["slug"],
) ?>"><?= ViewHelper::escape(
    $book["title"],
) ?></a></h3>
                    <p class="mt-1 truncate text-xs text-slate-500"><?= ViewHelper::escape(
    $book["author"],
) ?></p>
                    <p class="mt-auto pt-3 text-base font-bold text-orange-700"><?= ViewHelper::money(
    (int) $book["price"],
) ?></p>
                    <div class="mt-3 flex gap-2"><a
                            class="<?= $button ?> min-h-9 flex-1 bg-orange-700 px-2.5 py-1.5 text-xs text-white hover:bg-orange-800"
                            href="/books/<?= ViewHelper::escape(
     $book["slug"],
 ) ?>">Xem sách</a>
                        <form method="post" action="/wishlist/<?= (int) $book[
    "id"
] ?>/remove"><?= Csrf::field() ?><button
                                class="inline-flex size-9 items-center justify-center rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-100"
                                type="submit" aria-label="Xóa <?= ViewHelper::escape(
    $book["title"],
) ?> khỏi yêu thích"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span></button>
                        </form>
                    </div>
                </div>
            </article><?php endforeach; ?></div><?php endif; ?></section>
</div>