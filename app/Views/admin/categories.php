<?php use App\Core\Csrf;
use App\Helpers\ViewHelper;
$button =
    "inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-3.5 py-2 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
$field =
    "block min-h-10 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
?>
<div class="space-y-6">
    <header>
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Phân loại</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Danh mục sách</h2>
    </header><?php if (
    !empty($error)
): ?><div role="alert"
        class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800"><span
            class="material-symbols-outlined" aria-hidden="true">error</span><?= ViewHelper::escape(
    $error,
) ?></div><?php endif; ?><form class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" method="post"
        action="/admin/categories">
        <div class="mb-5 flex items-center gap-3"><span
                class="flex size-10 items-center justify-center rounded-xl bg-orange-50 text-orange-700"><span
                    class="material-symbols-outlined" aria-hidden="true">create_new_folder</span></span>
            <h3 class="text-lg font-bold text-slate-950">Thêm danh mục</h3>
        </div><?= Csrf::field() ?><div class="grid gap-4 md:grid-cols-2"><label
                class="text-sm font-semibold text-slate-800">Tên danh mục<input class="<?= $field ?> mt-2"
                    id="category-name" name="name" type="text" required></label><label
                class="text-sm font-semibold text-slate-800">Mô tả<textarea class="<?= $field ?> mt-2 min-h-11 resize-y"
                    id="category-description" name="description" rows="1"></textarea></label></div><button
            class="<?= $button ?> mt-5 bg-orange-700 text-white hover:bg-orange-800" type="submit"><span
                class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>Tạo danh mục</button>
    </form>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-[0.1em] text-slate-500">
                    <tr>
                        <th class="px-4 py-4">Tên danh mục</th>
                        <th class="px-4 py-4">Mô tả</th>
                        <th class="px-4 py-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100"><?php foreach (
     $categories ?? []
     as $category
 ): ?><tr class="text-slate-700">
                        <td class="px-4 py-4">
                            <form id="category-update-<?= (int) $category[
    "id"
] ?>" method="post" action="/admin/categories/<?= (int) $category[
    "id"
] ?>/update"></form><input form="category-update-<?= (int) $category[
    "id"
] ?>" type="hidden" name="_csrf" value="<?= ViewHelper::escape(
    Csrf::token(),
) ?>"><input class="<?= $field ?>" form="category-update-<?= (int) $category[
    "id"
] ?>" name="name" value="<?= ViewHelper::escape(
    $category["name"],
) ?>" required>
                        </td>
                        <td class="px-4 py-4"><input class="<?= $field ?>" form="category-update-<?= (int) $category[
    "id"
] ?>" name="description" value="<?= ViewHelper::escape(
    $category["description"] ?? "",
) ?>"></td>
                        <td class="px-4 py-4">
                            <div class="flex flex-wrap gap-2"><button
                                    class="<?= $button ?> bg-blue-800 text-white hover:bg-blue-950" form="category-update-<?= (int) $category[
     "id"
 ] ?>" type="submit">Lưu</button>
                                <form method="post" action="/admin/categories/<?= (int) $category[
    "id"
] ?>/delete"><?= Csrf::field() ?><button
                                        class="<?= $button ?> border border-red-200 bg-red-50 text-red-700 hover:bg-red-100"
                                        type="submit">Xóa</button></form>
                            </div>
                        </td>
                    </tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div>