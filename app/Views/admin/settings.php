<?php
use App\Core\Csrf;
use App\Helpers\ViewHelper;
$settings = $settings ?? [];
$settingMap = [];
foreach ($settings as $setting) {
    $settingMap[$setting["setting_key"]] = $setting;
}
$value = function (string $key, string $fallback = "") use (
    $settingMap,
): string {
    return ViewHelper::escape(
        (string) ($settingMap[$key]["setting_value"] ?? $fallback),
    );
};
$payosConfig = $payosConfig ?? [];
$payosValue = function (string $key, string $fallback = "") use (
    $payosConfig,
): string {
    return ViewHelper::escape((string) ($payosConfig[$key] ?? $fallback));
};
$configured = (bool) ($payosConfigured ?? false);
$googleConfig = $googleConfig ?? [];
$googleConfigured = (bool) ($googleConfigured ?? false);
$googleValue = function (string $key, string $fallback = "") use (
    $googleConfig,
): string {
    return ViewHelper::escape((string) ($googleConfig[$key] ?? $fallback));
};
$mailConfig = $mailConfig ?? [];
$mailConfigured = (bool) ($mailConfigured ?? false);
$card =
    "rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-200/60";
$field =
    "mt-2 block min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100";
$button =
    "inline-flex min-h-11 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100";
?>
<div class="space-y-6">
    <header class="flex flex-col gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">Hệ thống</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Cài đặt hệ thống</h2>
            <p class="mt-2 text-sm text-slate-500">Quản lý thông tin cửa hàng, thanh toán, Google OAuth và email SMTP.
            </p>
        </div><a class="<?= $button ?> border border-slate-300 bg-white text-slate-700 hover:bg-slate-50"
            href="/admin"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>Về
            tổng quan</a>
    </header><?php if (
     !empty($error)
 ): ?><div role="alert"
        class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800"><span
            class="material-symbols-outlined" aria-hidden="true">error</span><?= ViewHelper::escape(
    $error,
) ?></div><?php endif; ?><form class="space-y-6" method="post" action="/admin/settings"><?= Csrf::field() ?>
        <section class="<?= $card ?> p-5 sm:p-6">
            <div class="mb-6 flex items-center gap-3"><span
                    class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                        class="material-symbols-outlined" aria-hidden="true">storefront</span></span>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Cửa hàng</p>
                    <h3 class="mt-1 text-lg font-bold text-slate-950">Thông tin vận hành</h3>
                </div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2"><label class="text-sm font-semibold text-slate-800">Số điện thoại hỗ
                    trợ<input class="<?= $field ?>" name="shop_phone" type="tel" value="<?= $value(
    "SHOP_PHONE",
) ?>" placeholder="0901 234 567"></label><label class="text-sm font-semibold text-slate-800">Email hỗ trợ<input
                        class="<?= $field ?>" name="shop_email" type="email" value="<?= $value(
    "SHOP_EMAIL",
) ?>" placeholder="hello@mocban.vn"></label><label class="text-sm font-semibold text-slate-800">Phí vận chuyển mặc định
                    (VNĐ)<input class="<?= $field ?>" name="shipping_fee" type="number" min="0" value="<?= $value(
    "SHIPPING_FEE",
    "0",
) ?>"></label></div>
        </section>
        <section class="<?= $card ?> p-5 sm:p-6">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><span
                            class="material-symbols-outlined" aria-hidden="true">payments</span></span>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">PayOS</p>
                        <h3 class="mt-1 text-lg font-bold text-slate-950">Thanh toán online</h3>
                    </div>
                </div><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $configured
     ? "bg-emerald-50 text-emerald-700"
     : "bg-slate-100 text-slate-600" ?>"><?= $configured
    ? "Đã cấu hình"
    : "Chưa cấu hình" ?></span>
            </div>
            <p class="mb-5 text-sm leading-6 text-slate-500">Các khóa được mã hóa bằng APP_KEY trong cơ sở dữ liệu và
                hiển thị trực tiếp trong biểu mẫu quản trị.</p>
            <div class="grid gap-5 sm:grid-cols-2"><label class="text-sm font-semibold text-slate-800">Client ID<input
                        class="<?= $field ?>" name="payos_client_id" type="text" value="<?= $payosValue(
    "client_id",
) ?>" placeholder="Nhập Client ID PayOS" autocomplete="off"></label><label
                    class="text-sm font-semibold text-slate-800">API Key<input class="<?= $field ?>"
                        name="payos_api_key" type="text" value="<?= $payosValue(
    "api_key",
) ?>" placeholder="Nhập API Key PayOS" autocomplete="off"></label><label
                    class="text-sm font-semibold text-slate-800">Checksum Key<input class="<?= $field ?>"
                        name="payos_checksum_key" type="text" value="<?= $payosValue(
    "checksum_key",
) ?>" placeholder="Nhập Checksum Key PayOS" autocomplete="off"></label></div>
            <p class="mt-5 rounded-xl border-l-4 border-orange-500 bg-orange-50 px-4 py-3 text-sm text-orange-900">
                Webhook: <code>http://<?= ViewHelper::escape(
    (string) ($_SERVER["HTTP_HOST"] ?? "localhost"),
) ?>/payment/payos/webhook</code></p>
        </section>
        <section class="<?= $card ?> p-5 sm:p-6">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-800"><span
                            class="material-symbols-outlined" aria-hidden="true">login</span></span>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Google OAuth</p>
                        <h3 class="mt-1 text-lg font-bold text-slate-950">Đăng nhập bằng Google</h3>
                    </div>
                </div><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $googleConfigured
     ? "bg-emerald-50 text-emerald-700"
     : "bg-slate-100 text-slate-600" ?>"><?= $googleConfigured
    ? "Đã cấu hình"
    : "Chưa cấu hình" ?></span>
            </div>
            <p class="mb-5 text-sm leading-6 text-slate-500">Nhập OAuth Client loại Web application để bật đăng nhập
                Google.</p>
            <div class="grid gap-5 sm:grid-cols-2"><label class="text-sm font-semibold text-slate-800">Client ID<input
                        class="<?= $field ?>" name="google_client_id" type="text" value="<?= $googleValue(
    "client_id",
) ?>" placeholder="xxxx.apps.googleusercontent.com" autocomplete="off"></label><label
                    class="text-sm font-semibold text-slate-800">Client Secret<input class="<?= $field ?>"
                        name="google_client_secret" type="text" value="<?= $googleValue(
    "client_secret",
) ?>" placeholder="Nhập Client Secret" autocomplete="off"></label><label
                    class="text-sm font-semibold text-slate-800 sm:col-span-2">Redirect URI<input class="<?= $field ?>"
                        name="google_redirect_uri" type="url" value="<?= $googleValue(
    "redirect_uri",
) ?>" placeholder="http://localhost/auth/google/callback"></label></div>
            <p class="mt-5 rounded-xl border-l-4 border-orange-500 bg-orange-50 px-4 py-3 text-sm text-orange-900">Thêm
                đúng URI này vào Google Cloud Console: <code><?= ViewHelper::escape(
    (string) ($googleConfig["redirect_uri"] ?? ""),
) ?></code></p>
        </section>
        <section class="<?= $card ?> p-5 sm:p-6">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3"><span
                        class="flex size-10 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><span
                            class="material-symbols-outlined" aria-hidden="true">mail</span></span>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-500">Email</p>
                        <h3 class="mt-1 text-lg font-bold text-slate-950">Cấu hình email gửi</h3>
                    </div>
                </div><span class="rounded-full px-2.5 py-1 text-xs font-semibold <?= $mailConfigured
     ? "bg-emerald-50 text-emerald-700"
     : "bg-slate-100 text-slate-600" ?>"><?= $mailConfigured
    ? "Đã cấu hình"
    : "Chưa cấu hình" ?></span>
            </div>
            <p class="mb-5 text-sm leading-6 text-slate-500">Email xác thực được gửi qua SMTP. Mật khẩu SMTP được mã hóa
                trong database.</p>
            <div class="grid gap-5 sm:grid-cols-2"><label class="text-sm font-semibold text-slate-800">SMTP Host<input
                        class="<?= $field ?>" name="mail_smtp_host" type="text" value="<?= ViewHelper::escape(
    (string) ($mailConfig["host"] ?? ""),
) ?>" placeholder="smtp.gmail.com"></label><label class="text-sm font-semibold text-slate-800">SMTP Port<input
                        class="<?= $field ?>" name="mail_smtp_port" type="number" min="1" value="<?= (int) ($mailConfig[
    "port"
] ??
    587) ?>"></label><label class="text-sm font-semibold text-slate-800">SMTP Username<input class="<?= $field ?>"
                        name="mail_smtp_username" type="text" value="<?= ViewHelper::escape(
    (string) ($mailConfig["username"] ?? ""),
) ?>" autocomplete="off"></label><label class="text-sm font-semibold text-slate-800">SMTP Password<input
                        class="<?= $field ?>" name="mail_smtp_password" type="text" value="<?= ViewHelper::escape(
    (string) ($mailConfig["password"] ?? ""),
) ?>" autocomplete="off"></label><label class="text-sm font-semibold text-slate-800">Encryption<select
                        class="<?= $field ?>" name="mail_smtp_encryption">
                        <option value="tls" <?= ($mailConfig[
    "encryption"
] ??
    "tls") ===
"tls"
    ? "selected"
    : "" ?>>TLS / STARTTLS</option>
                        <option value="ssl" <?= ($mailConfig[
    "encryption"
] ??
    "") ===
"ssl"
    ? "selected"
    : "" ?>>SSL</option>
                        <option value="none" <?= ($mailConfig["encryption"] ??
    "") ===
"none"
    ? "selected"
    : "" ?>>Không mã hóa</option>
                    </select></label><label class="text-sm font-semibold text-slate-800">Địa chỉ email gửi<input
                        class="<?= $field ?>" name="mail_from" type="email" value="<?= ViewHelper::escape(
    (string) ($mailConfig["from"] ?? ""),
) ?>" placeholder="no-reply@example.com"></label><label class="text-sm font-semibold text-slate-800">Tên người
                    gửi<input class="<?= $field ?>" name="mail_from_name" type="text" value="<?= ViewHelper::escape(
    (string) ($mailConfig["from_name"] ?? ""),
) ?>" placeholder="Nhà sách BookFlower"></label></div>
        </section>
        <div class="flex justify-end"><button class="<?= $button ?> bg-orange-700 text-white hover:bg-orange-800"
                type="submit"><span class="material-symbols-outlined text-[19px]" aria-hidden="true">save</span>Lưu cài
                đặt</button></div>
    </form>
</div>