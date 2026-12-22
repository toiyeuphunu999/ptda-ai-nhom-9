<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class PageController extends Controller
{
    public function show(string $page): void
    {
        $pageTitles = [
            "about" => "Về chúng tôi",
            "contact" => "Liên hệ",
            "faq" => "Câu hỏi thường gặp",
            "terms" => "Điều khoản sử dụng",
            "privacy" => "Chính sách bảo mật",
            "shipping" => "Chính sách giao hàng",
            "returns" => "Chính sách đổi trả",
            "guide" => "Hướng dẫn mua hàng",
        ];

        if (!isset($pageTitles[$page])) {
            http_response_code(404);
            $this->view->render("errors/error", [
                "title" => "Không tìm thấy trang",
                "errorCode" => "404",
                "errorTitle" => "Không tìm thấy trang",
                "errorMessage" => "Trang thông tin bạn truy cập không tồn tại.",
                "errorLabel" => "Hãy quay về trang chủ để tiếp tục.",
            ]);
            return;
        }

        $this->view->render("shop/" . $page, ["title" => $pageTitles[$page]]);
    }
    public function about(): void
    {
        $this->show("about");
    }

    public function contact(): void
    {
        $this->show("contact");
    }

    public function faq(): void
    {
        $this->show("faq");
    }

    public function terms(): void
    {
        $this->show("terms");
    }

    public function privacy(): void
    {
        $this->show("privacy");
    }

    public function shipping(): void
    {
        $this->show("shipping");
    }

    public function returns(): void
    {
        $this->show("returns");
    }

    public function guide(): void
    {
        $this->show("guide");
    }
}
