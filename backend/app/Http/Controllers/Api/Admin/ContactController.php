<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Contact::query()->with('user:id,name,email')->orderByDesc('id');
        $this->applyKeyword($query, $request, ['name', 'email', 'phone', 'subject', 'message']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return $this->paginatedResponse($query->paginate($this->resolvePerPage($request, 12)));
    }

    public function show(int $id): JsonResponse
    {
        $contact = Contact::with('user:id,name,email')->find($id);
        if (!$contact) {
            return $this->errorResponse('Không tìm thấy liên hệ.', 404);
        }

        return $this->successResponse($contact);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return $this->errorResponse('Không tìm thấy liên hệ.', 404);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'resolved'])],
            'admin_note' => ['nullable', 'string'],
        ]);

        if ($data['status'] === 'resolved' && $contact->replied_at === null) {
            $data['replied_at'] = now();
        }

        $contact->update($data);

        return $this->successResponse($contact->fresh(), 'Cập nhật xử lý liên hệ thành công');
    }

    public function destroy(int $id): JsonResponse
    {
        $contact = Contact::find($id);
        if (!$contact) {
            return $this->errorResponse('Không tìm thấy liên hệ.', 404);
        }

        $contact->delete();

        return $this->successResponse(null, 'Xóa liên hệ thành công');
    }
}
