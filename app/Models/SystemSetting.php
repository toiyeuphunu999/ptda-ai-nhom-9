<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use RuntimeException;

final class SystemSetting
{
    private const PAYOS_API_URL = "https://api-merchant.payos.vn";

    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function allForAdmin(): array
    {
        $rows = $this->database
            ->connection()
            ->query(
                "SELECT setting_key, setting_value, is_secret, updated_at FROM system_settings ORDER BY setting_key",
            )
            ->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            if ((int) $row["is_secret"] === 1) {
                $row["setting_value"] = $row["setting_value"] ? "••••••••" : "";
            }
            $settings[] = $row;
        }
        return $settings;
    }

    public function payOSConfig(): array
    {
        return [
            "client_id" => $this->configValue("PAYOS_CLIENT_ID"),
            "api_key" => $this->configValue("PAYOS_API_KEY"),
            "checksum_key" => $this->configValue("PAYOS_CHECKSUM_KEY"),
            "api_url" => self::PAYOS_API_URL,
            "app_url" => $this->currentHttpHost(),
        ];
    }

    public function googleConfig(): array
    {
        $redirectUri = $this->configValue("GOOGLE_REDIRECT_URI");
        if ($redirectUri === "") {
            $redirectUri = $this->currentHttpHost() . "/auth/google/callback";
        }
        return [
            "client_id" => $this->configValue("GOOGLE_CLIENT_ID"),
            "client_secret" => $this->configValue("GOOGLE_CLIENT_SECRET"),
            "redirect_uri" => $redirectUri,
        ];
    }

    public function mailConfig(): array
    {
        $smtpPort = $this->configValue("MAIL_SMTP_PORT");
        if ($smtpPort === "") {
            $smtpPort = "587";
        }
        $encryption = $this->configValue("MAIL_SMTP_ENCRYPTION");
        if ($encryption === "") {
            $encryption = "tls";
        }
        $from = $this->configValue("MAIL_FROM");
        if ($from === "") {
            $from = "no-reply@localhost";
        }
        $fromName = $this->configValue("MAIL_FROM_NAME");
        if ($fromName === "") {
            $fromName = "Nhà sách BookFlower";
        }
        return [
            "host" => $this->configValue("MAIL_SMTP_HOST"),
            "port" => (int) $smtpPort,
            "username" => $this->configValue("MAIL_SMTP_USERNAME"),
            "password" => $this->configValue("MAIL_SMTP_PASSWORD"),
            "encryption" => strtolower($encryption),
            "from" => $from,
            "from_name" => $fromName,
        ];
    }

    private function configValue(string $key): string
    {
        $stored = $this->get($key);
        if ($stored !== null && $stored !== "") {
            return $stored;
        }

        $environmentValue = getenv($key);
        if (
            $environmentValue === false ||
            $environmentValue === "" ||
            $environmentValue === "0"
        ) {
            return "";
        }

        return (string) $environmentValue;
    }

    private function currentHttpHost(): string
    {
        $configuredUrl = trim((string) getenv("APP_URL"));
        if (
            $configuredUrl !== "" &&
            filter_var($configuredUrl, FILTER_VALIDATE_URL) !== false
        ) {
            return rtrim($configuredUrl, "/");
        }

        $host = strtolower(trim((string) ($_SERVER["HTTP_HOST"] ?? "")));
        $host = preg_replace("/:\\d+$/", "", $host) ?: "";

        // Khi hosting không truyền APP_URL, dùng domain request đã được allowlist.
        if (
            $host === "nhom9.khagnguyen.cv" ||
            $host === "www.nhom9.khagnguyen.cv"
        ) {
            return "https://" . $host;
        }

        if ($host === "localhost" || $host === "127.0.0.1") {
            $scheme =
                !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"
                    ? "https"
                    : "http";
            $port = (string) ($_SERVER["SERVER_PORT"] ?? "");
            $defaultPort = ($scheme === "https" ? "443" : "80");

            return $scheme . "://" . $host .
                ($port !== "" && $port !== $defaultPort ? ":" . $port : "");
        }

        return "http://localhost";
    }

    public function get(string $key): ?string
    {
        $statement = $this->database
            ->connection()
            ->prepare(
                "SELECT setting_value, is_secret FROM system_settings WHERE setting_key = :setting_key LIMIT 1",
            );
        $statement->execute(["setting_key" => $key]);
        $row = $statement->fetch();
        if (!$row) {
            return null;
        }

        if ((int) $row["is_secret"] === 1) {
            return $this->decrypt((string) $row["setting_value"]);
        }

        return (string) $row["setting_value"];
    }

    public function saveMany(array $settings, int $updatedBy): void
    {
        $databaseConnection = $this->database->connection();
        $databaseConnection->beginTransaction();
        try {
            $statement = $databaseConnection->prepare(
                "INSERT INTO system_settings (setting_key, setting_value, is_secret, updated_by) VALUES (:setting_key, :setting_value, :is_secret, :updated_by) ON DUPLICATE KEY UPDATE setting_value = :updated_value, is_secret = :updated_secret, updated_by = :updated_by_update",
            );
            foreach ($settings as $key => $data) {
                $value = (string) ($data["value"] ?? "");
                $secret = (bool) ($data["secret"] ?? false);
                // Ô secret để trống luôn giữ nguyên cấu hình cũ; nếu chưa có thì không tạo bản ghi rỗng.
                if ($secret && trim($value) === "") {
                    continue;
                }
                $stored = $secret ? $this->encrypt($value) : $value;
                $secretFlag = $secret ? 1 : 0;
                $parameters = [
                    "setting_key" => $key,
                    "setting_value" => $stored,
                    "is_secret" => $secretFlag,
                    "updated_by" => $updatedBy,
                    "updated_value" => $stored,
                    "updated_secret" => $secretFlag,
                    "updated_by_update" => $updatedBy,
                ];
                $statement->execute($parameters);
            }
            $databaseConnection->commit();
        } catch (\Throwable $exception) {
            if ($databaseConnection->inTransaction()) {
                $databaseConnection->rollBack();
            }
            throw $exception;
        }
    }

    public function dataFromInput(array $input): array
    {
        $shopPhone = trim((string) ($input["shop_phone"] ?? ""));
        $shopEmail = trim((string) ($input["shop_email"] ?? ""));
        $payosClientId = trim((string) ($input["payos_client_id"] ?? ""));
        $payosApiKey = trim((string) ($input["payos_api_key"] ?? ""));
        $payosChecksumKey = trim((string) ($input["payos_checksum_key"] ?? ""));
        $googleClientId = trim((string) ($input["google_client_id"] ?? ""));
        $googleClientSecret = trim(
            (string) ($input["google_client_secret"] ?? ""),
        );
        $googleRedirectUri = trim(
            (string) ($input["google_redirect_uri"] ?? ""),
        );
        $mailFrom = trim((string) ($input["mail_from"] ?? ""));
        $mailFromName = trim((string) ($input["mail_from_name"] ?? ""));
        $smtpHost = trim((string) ($input["mail_smtp_host"] ?? ""));
        $smtpUsername = trim((string) ($input["mail_smtp_username"] ?? ""));
        $smtpPassword = trim((string) ($input["mail_smtp_password"] ?? ""));
        $smtpEncryption = $input["mail_smtp_encryption"] ?? "tls";
        if (!in_array($smtpEncryption, ["tls", "ssl", "none"], true)) {
            $smtpEncryption = "tls";
        }
        if (
            $shopEmail !== "" &&
            !filter_var($shopEmail, FILTER_VALIDATE_EMAIL)
        ) {
            throw new RuntimeException("Email cửa hàng không hợp lệ.");
        }

        if ($mailFrom !== "" && !filter_var($mailFrom, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException("Email gửi đi không hợp lệ.");
        }

        if (
            $googleRedirectUri !== "" &&
            !filter_var($googleRedirectUri, FILTER_VALIDATE_URL)
        ) {
            throw new RuntimeException("Địa chỉ callback Google không hợp lệ.");
        }

        if ($smtpHost !== "" && mb_strlen($smtpHost) > 190) {
            throw new RuntimeException("Tên máy chủ SMTP quá dài.");
        }

        $smtpPort = (int) ($input["mail_smtp_port"] ?? 587);
        if ($smtpPort < 1 || $smtpPort > 65535) {
            throw new RuntimeException("Cổng SMTP không hợp lệ.");
        }

        $shippingFee = (int) ($input["shipping_fee"] ?? 0);
        if ($shippingFee < 0) {
            throw new RuntimeException("Phí vận chuyển không hợp lệ.");
        }
        return [
            "SHOP_PHONE" => ["value" => $shopPhone, "secret" => false],
            "SHOP_EMAIL" => ["value" => $shopEmail, "secret" => false],
            "SHIPPING_FEE" => [
                "value" => (string) max(0, (int) ($input["shipping_fee"] ?? 0)),
                "secret" => false,
            ],
            "PAYOS_CLIENT_ID" => ["value" => $payosClientId, "secret" => true],
            "PAYOS_API_KEY" => ["value" => $payosApiKey, "secret" => true],
            "PAYOS_CHECKSUM_KEY" => [
                "value" => $payosChecksumKey,
                "secret" => true,
            ],
            "GOOGLE_CLIENT_ID" => [
                "value" => $googleClientId,
                "secret" => true,
            ],
            "GOOGLE_CLIENT_SECRET" => [
                "value" => $googleClientSecret,
                "secret" => true,
            ],
            "GOOGLE_REDIRECT_URI" => [
                "value" => $googleRedirectUri,
                "secret" => false,
            ],
            "MAIL_FROM" => ["value" => $mailFrom, "secret" => false],
            "MAIL_FROM_NAME" => ["value" => $mailFromName, "secret" => false],
            "MAIL_SMTP_HOST" => ["value" => $smtpHost, "secret" => false],
            "MAIL_SMTP_PORT" => [
                "value" => (string) max(
                    1,
                    (int) ($input["mail_smtp_port"] ?? 587),
                ),
                "secret" => false,
            ],
            "MAIL_SMTP_USERNAME" => [
                "value" => $smtpUsername,
                "secret" => false,
            ],
            "MAIL_SMTP_PASSWORD" => [
                "value" => $smtpPassword,
                "secret" => true,
            ],
            "MAIL_SMTP_ENCRYPTION" => [
                "value" => $smtpEncryption,
                "secret" => false,
            ],
        ];
    }

    public function adminViewData(?string $error = null): array
    {
        $payos = $this->payOSConfig();
        $google = $this->googleConfig();
        $mail = $this->mailConfig();
        return [
            "title" => "Cài đặt hệ thống",
            "settings" => $this->allForAdmin(),
            "payosConfig" => $payos,
            "payosConfigured" =>
                trim((string) ($payos["client_id"] ?? "")) !== "" &&
                trim((string) ($payos["api_key"] ?? "")) !== "" &&
                trim((string) ($payos["checksum_key"] ?? "")) !== "",
            "googleConfig" => $google,
            "googleConfigured" =>
                trim((string) ($google["client_id"] ?? "")) !== "" &&
                trim((string) ($google["client_secret"] ?? "")) !== "" &&
                trim((string) ($google["redirect_uri"] ?? "")) !== "",
            "mailConfig" => $mail,
            "mailConfigured" =>
                trim((string) ($mail["host"] ?? "")) !== "" &&
                filter_var(
                    (string) ($mail["from"] ?? ""),
                    FILTER_VALIDATE_EMAIL,
                ) !== false,
            "error" => $error,
        ];
    }

    private function encryptionKey(): string
    {
        $appKey = (string) (getenv("APP_KEY") ?: "");
        if ($appKey === "") {
            $keyFile = dirname(__DIR__, 2) . "/storage/app.key";
            if (is_file($keyFile)) {
                $appKey = trim((string) file_get_contents($keyFile));
            } else {
                $appKey = base64_encode(random_bytes(32));
                $storage = dirname($keyFile);
                if (!is_dir($storage)) {
                    mkdir($storage, 0750, true);
                }
                if (file_put_contents($keyFile, $appKey, LOCK_EX) === false) {
                    throw new RuntimeException(
                        "Không thể tạo khóa bảo mật local. Hãy cấu hình APP_KEY trên máy chủ.",
                    );
                }
                @chmod($keyFile, 0600);
            }
        }
        if ($appKey === "") {
            throw new RuntimeException("Khóa bảo mật không hợp lệ.");
        }
        return hash("sha256", $appKey, true);
    }

    private function encrypt(string $value): string
    {
        $key = $this->encryptionKey();
        if (function_exists("sodium_crypto_secretbox")) {
            $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
            return "enc:s:" .
                base64_encode(
                    $nonce . sodium_crypto_secretbox($value, $nonce, $key),
                );
        }
        if (!function_exists("openssl_encrypt")) {
            throw new RuntimeException(
                "PHP cần bật Sodium hoặc OpenSSL extension.",
            );
        }
        $iv = random_bytes(12);
        $tag = "";
        $cipher = openssl_encrypt(
            $value,
            "aes-256-gcm",
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
        );
        if ($cipher === false) {
            throw new RuntimeException("Không thể mã hóa cấu hình hệ thống.");
        }
        return "enc:o:" . base64_encode($iv . $tag . $cipher);
    }

    private function decrypt(string $value): string
    {
        $key = $this->encryptionKey();
        if (
            str_starts_with($value, "enc:s:") &&
            function_exists("sodium_crypto_secretbox_open")
        ) {
            $raw = base64_decode(substr($value, 6), true);
            if (
                $raw === false ||
                strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES
            ) {
                return "";
            }
            $plain = sodium_crypto_secretbox_open(
                substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
                substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),
                $key,
            );
            return $plain === false ? "" : $plain;
        }
        if (
            str_starts_with($value, "enc:o:") &&
            function_exists("openssl_decrypt")
        ) {
            $raw = base64_decode(substr($value, 6), true);
            if ($raw === false || strlen($raw) <= 28) {
                return "";
            }
            $iv = substr($raw, 0, 12);
            $tag = substr($raw, 12, 16);
            $cipher = substr($raw, 28);
            $plain = openssl_decrypt(
                $cipher,
                "aes-256-gcm",
                $key,
                OPENSSL_RAW_DATA,
                $iv,
                $tag,
            );
            return $plain === false ? "" : $plain;
        }
        return "";
    }
}
