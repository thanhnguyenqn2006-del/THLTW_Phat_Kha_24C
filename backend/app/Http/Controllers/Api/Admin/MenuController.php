<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Menu::query()->with('parent:id,name')->withCount('children')->orderBy('position')->orderBy('sort_order');
        $this->applyKeyword($query, $request, ['name', 'link']);

        if ($request->filled('position')) {
            $query->where('position', $request->query('position'));
        }
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 20)));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'link' => ['required', 'string', 'max:255'],
            'position' => ['required', Rule::in(['header', 'footer'])],
            'target' => ['nullable', Rule::in(['_self', '_blank'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['target'] = $data['target'] ?? '_self';
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? true;

        return $this->successResponse(Menu::create($data), 'Thêm mục menu thành công', 201);
    }

    public function show(int $id): JsonResponse
    {
        $menu = Menu::with(['parent:id,name', 'children'])->find($id);
        if (!$menu) {
            return $this->errorResponse('Không tìm thấy mục menu.', 404);
        }

        return $this->successResponse($menu);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return $this->errorResponse('Không tìm thấy mục menu.', 404);
        }

        $data = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'name' => ['required', 'string', 'max:255'],
            'link' => ['required', 'string', 'max:255'],
            'position' => ['required', Rule::in(['header', 'footer'])],
            'target' => ['nullable', Rule::in(['_self', '_blank'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (($data['parent_id'] ?? null) === $id) {
            return $this->errorResponse('Mục menu không thể tự làm menu cha của chính nó.', 422);
        }

        $menu->update($data);

        return $this->successResponse($menu->fresh(), 'Cập nhật mục menu thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $menu = Menu::withCount('children')->find($id);
        if (!$menu) {
            return $this->errorResponse('Không tìm thấy mục menu.', 404);
        }

        if ($menu->children_count > 0) {
            return $this->errorResponse("Không thể xóa menu đang có {$menu->children_count} menu con.", 422);
        }

        $menu->delete();

        return $this->successResponse(null, 'Xóa mục menu thành công');
    }
}
