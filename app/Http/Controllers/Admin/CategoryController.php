<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveCategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->select(['id', 'name', 'created_at'])
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new Category,
        ]);
    }

    public function store(SaveCategoryRequest $request): RedirectResponse
    {
        $this->persistCategory(function () use ($request): void {
            Category::create($request->validated());
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم إنشاء الفئة بنجاح.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(SaveCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->persistCategory(function () use ($request, $category): void {
            $category->update($request->validated());
        });

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح.');
    }

    private function persistCategory(callable $operation): void
    {
        try {
            $operation();
        } catch (QueryException $exception) {
            if (! $this->isNameUniqueConstraintViolation($exception)) {
                throw $exception;
            }

            throw ValidationException::withMessages([
                'name' => 'اسم الفئة مستخدم بالفعل.',
            ]);
        }
    }

    private function isNameUniqueConstraintViolation(QueryException $exception): bool
    {
        $errorInfo = $exception->errorInfo ?? [];
        $sqlState = $errorInfo[0] ?? null;
        $driverCode = (int) ($errorInfo[1] ?? 0);
        $message = strtolower((string) ($errorInfo[2] ?? $exception->getMessage()));

        if ($sqlState !== '23000') {
            return false;
        }

        return ($driverCode === 1062 && str_contains($message, 'categories_name_unique'))
            || ($driverCode === 19 && str_contains($message, 'categories.name'));
    }
}
