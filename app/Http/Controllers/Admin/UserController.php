<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
	public function __construct()
	{
		// Chỉ cho user đã đăng nhập (route nhóm admin đã có OTP)
		$this->middleware(['auth']);
	}

	// Danh sách người dùng (bao gồm cả admin), có tìm kiếm và lọc
	public function index(Request $request)
	{
		// Lấy các tham số lọc từ request
		$q = trim((string) $request->query('q', ''));
		$role = $request->query('role', '');
		$status = $request->query('status', '');
		$sort = $request->query('sort', 'newest');

		$users = User::query()
			->when($q !== '', function ($qr) use ($q) {
				// Tìm theo tên hoặc email
				$kw = '%' . $q . '%';
				$qr->where(function ($sub) use ($kw) {
					$sub->where('name', 'like', $kw)
						->orWhere('email', 'like', $kw);
				});
			})
			->when($role !== '', function ($qr) use ($role) {
				// Lọc theo vai trò
				if ($role === 'admin') {
					$qr->where('is_admin', true);
				} elseif ($role === 'customer') {
					$qr->where('is_admin', false);
				}
			})
			->when($status !== '', function ($qr) use ($status) {
				// Lọc theo trạng thái xác thực email
				if ($status === 'verified') {
					$qr->whereNotNull('email_verified_at');
				} elseif ($status === 'unverified') {
					$qr->whereNull('email_verified_at');
				}
			})
			->when($sort, function ($qr) use ($sort) {
				// Sắp xếp theo các tiêu chí
				switch ($sort) {
					case 'oldest':
						$qr->orderBy('created_at', 'asc');
						break;
					case 'name_asc':
						$qr->orderBy('name', 'asc');
						break;
					case 'name_desc':
						$qr->orderBy('name', 'desc');
						break;
					case 'newest':
					default:
						$qr->orderBy('created_at', 'desc');
						break;
				}
			})
			->paginate(12)
			->withQueryString();

		return view('admin.users.index', compact('users', 'q', 'role', 'status', 'sort'));
	}

	// Chi tiết người dùng
	public function show(User $user)
	{
		return view('admin.users.show', compact('user'));
	}

	// Form sửa
	public function edit(User $user)
	{
		return view('admin.users.edit', compact('user'));
	}

	// Cập nhật
	public function update(Request $request, User $user)
	{
		// Validate dữ liệu đầu vào
		$request->validate([
			'name' => ['required', 'string', 'max:255'],
			'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
			'password' => ['nullable', 'string', 'min:6'],
			'role' => ['nullable', 'string', 'max:100'],
			'is_admin' => ['required', 'in:0,1'], // đảm bảo gửi lên 0/1
		]);

		// Chuẩn bị dữ liệu để cập nhật
		$data = $request->only(['name', 'email', 'role']);
		$data['is_admin'] = (int) $request->input('is_admin', 0);

		// Đổi mật khẩu nếu có nhập (mã hóa)
		if ($request->filled('password')) {
			$data['password'] = bcrypt($request->password);
		}

		$user->update($data);

		return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
	}

	// Xóa người dùng
	public function destroy(User $user)
	{
		$user->delete();
		return redirect()->route('admin.users.index')->with('success', 'Đã xóa người dùng!');
	}
}