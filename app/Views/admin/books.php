<?php use App\Helpers\ViewHelper;
use App\Core\Csrf;
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="space-y-6">
    <header class="flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Kho sách</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Danh sách sách</h2>
            <p class="mt-2 text-sm text-slate-500">Quản lý giá bán, tồn kho và trạng thái hiển thị.</p>
        </div><a class="<?= $button ?> bg-orange-700 text-white hover:bg-orange-800" href="/admin/books/create"><span
                class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>Thêm sách</a>
    </header>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.1em] text-slate-500">
                    <tr>
                        <th class="px-4 py-4">Tên sách</th>
                        <th class="px-4 py-4">Tác giả</th>
                        <th class="px-4 py-4">Giá bán</th>
                        <th class="px-4 py-4">Tồn kho</th>
                        <th class="px-4 py-4">Trạng thái</th>
                        <th class="px-4 py-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100"><?php foreach (
     $books ?? []
     as $book
 ): ?><tr class="text-slate-700 transition hover:bg-blue-50/50">
                        <td class="max-w-[300px] px-4 py-4"><strong class="block truncate text-slate-900"><?= ViewHelper::escape(
    $book["title"],
) ?></strong></td>
                        <td class="px-4 py-4"><?= ViewHelper::escape(
    $book["author"],
) ?></td>
                        <td class="px-4 py-4 font-semibold text-slate-950"><?= ViewHelper::money(
    (int) $book["price"],
) ?></td>
                        <td class="px-4 py-4"><?= (int) $book[
    "stock_quantity"
] ?></td>
                        <td class="px-4 py-4"><span
                                class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700"><?= ViewHelper::escape(
    ViewHelper::bookStatus((string) $book["status"]),
) ?></span></td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2"><a
                                    class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
                                    href="/admin/books/<?= (int) $book[
     "id"
 ] ?>/edit"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>Sửa</a>
                                <form method="post" action="/admin/books/<?= (int) $book[
    "id"
] ?>/delete"><?= Csrf::field() ?><button
                                        class="<?= $button ?> border border-red-200 bg-red-50 text-red-700 hover:bg-red-100"
                                        type="submit"><span class="material-symbols-outlined text-[16px]"
                                            aria-hidden="true">delete</span>Xóa</button></form>
                            </div>
                        </td>
                    </tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div>