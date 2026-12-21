<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Session;
use App\Models\Book;
use App\Models\Category;
use Throwable;

class AdminCatalogController extends AdminController
{
    private function bookModel(): Book
    {
        return new Book($this->database());
    }

    private function categoryModel(): Category
    {
        return new Category($this->database());
    }

    public function books(): void
    {
        $this->authorize();
        $data = ["title" => "Quản lý sách"];
        $data["books"] = $this->bookModel()->allForAdmin();
        $this->view->render("admin/books", $data, "admin");
    }

    public function bookCreate(): void
    {
        $this->authorize();
        $data = ["title" => "Thêm sách"];
        $data["categories"] = $this->categoryModel()->all();
        $this->view->render("admin/book_form", $data, "admin");
    }

    public function bookEdit(string $id): void
    {
        $this->authorize();
        $bookModel = $this->bookModel();
        $data = ["title" => "Chỉnh sửa sách"];
        $data["book"] = $bookModel->findById((int) $id);
        $data["categories"] = $this->categoryModel()->all();
        $this->view->render("admin/book_form", $data, "admin");
    }

    public function bookStore(): void
    {
        $this->authorize();
        try {
            Csrf::verify($_POST["_csrf"] ?? null);
            $bookModel = $this->bookModel();
            $bookModel->create($bookModel->dataFromInput($_POST));
            Session::flash("success", "Đã thêm sách thành công.");
            header("Location: /admin/books");
        } catch (Throwable $exception) {
            error_log("Admin book create failed: " . $exception->getMessage());
            $data = ["title" => "Thêm sách"];
            $data["error"] = $exception->getMessage();
            $data["categories"] = $this->categoryModel()->all();
            $this->view->render("admin/book_form", $data, "admin");
        }
    }

    public function bookUpdate(string $id): void
    {
        $this->authorize();
        try {
            Csrf::verify($_POST["_csrf"] ?? null);
            $bookModel = $this->bookModel();
            $bookModel->update((int) $id, $bookModel->dataFromInput($_POST));
            Session::flash("success", "Đã cập nhật sách thành công.");
            header("Location: /admin/books");
        } catch (Throwable $exception) {
            error_log("Admin book update failed: " . $exception->getMessage());
            $bookModel = $this->bookModel();
            $data = ["title" => "Chỉnh sửa sách"];
            $data["error"] = $exception->getMessage();
            $data["book"] = $bookModel->findById((int) $id);
            $data["categories"] = $this->categoryModel()->all();
            $this->view->render("admin/book_form", $data, "admin");
        }
    }

    public function bookDelete(string $id): void
    {
        $this->authorize();
        Csrf::verify($_POST["_csrf"] ?? null);
        $this->bookModel()->delete((int) $id);
        Session::flash("success", "Đã xóa sách thành công.");
        header("Location: /admin/books");
    }

    public function categories(): void
    {
        $this->authorize();
        $data = ["title" => "Danh mục"];
        $data["categories"] = $this->categoryModel()->all();
        $this->view->render("admin/categories", $data, "admin");
    }

    public function categoryStore(): void
    {
        $this->authorize();
        try {
            Csrf::verify($_POST["_csrf"] ?? null);
            $categoryModel = $this->categoryModel();
            $category = $categoryModel->dataFromInput($_POST);
            $categoryModel->create($category[0], $category[1], $category[2]);
            Session::flash("success", "Đã thêm danh mục thành công.");
            header("Location: /admin/categories");
        } catch (Throwable $exception) {
            $this->showCategoryError($exception->getMessage());
        }
    }

    public function categoryUpdate(string $id): void
    {
        $this->authorize();
        try {
            Csrf::verify($_POST["_csrf"] ?? null);
            $categoryModel = $this->categoryModel();
            $category = $categoryModel->dataFromInput($_POST);
            $categoryModel->update(
                (int) $id,
                $category[0],
                $category[1],
                $category[2],
            );
            Session::flash("success", "Đã cập nhật danh mục thành công.");
            header("Location: /admin/categories");
        } catch (Throwable $exception) {
            $this->showCategoryError($exception->getMessage());
        }
    }

    public function categoryDelete(string $id): void
    {
        $this->authorize();
        Csrf::verify($_POST["_csrf"] ?? null);
        $this->categoryModel()->delete((int) $id);
        Session::flash("success", "Đã xóa danh mục thành công.");
        header("Location: /admin/categories");
    }

    private function showCategoryError(string $error): void
    {
        http_response_code(422);
        $data = ["title" => "Danh mục"];
        $data["error"] = $error;
        $data["categories"] = $this->categoryModel()->all();
        $this->view->render("admin/categories", $data, "admin");
    }
}
