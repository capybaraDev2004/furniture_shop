<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // Danh sách địa chỉ và form thêm mới
    public function index()
    {
        $addresses = Address::where('user_id', Auth::id())->orderByDesc('is_default')->latest()->get();
        return view('addresses.index', compact('addresses'));
    }

    // Lưu địa chỉ mới
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['user_id'] = Auth::id();

        // Nếu đánh dấu mặc định -> bỏ mặc định các địa chỉ khác
        if (!empty($data['is_default'])) {
            Address::where('user_id', Auth::id())->update(['is_default' => 0]);
            $data['is_default'] = 1;
        }

        Address::create($data);
        return back()->with('success', 'Đã lưu địa chỉ thành công');
    }

    // Cập nhật địa chỉ
    public function update(Request $request, Address $address)
    {
        $this->authorizeOwner($address);
        $data = $this->validateData($request);

        if (!empty($data['is_default'])) {
            Address::where('user_id', Auth::id())->update(['is_default' => 0]);
            $data['is_default'] = 1;
        }

        $address->update($data);
        return back()->with('success', 'Đã cập nhật địa chỉ');
    }

    // Xóa địa chỉ
    public function destroy(Address $address)
    {
        $this->authorizeOwner($address);
        $address->delete();
        return back()->with('success', 'Đã xóa địa chỉ');
    }

    // Đặt mặc định
    public function setDefault(Address $address)
    {
        $this->authorizeOwner($address);
        Address::where('user_id', Auth::id())->update(['is_default' => 0]);
        $address->update(['is_default' => 1]);
        return back()->with('success', 'Đã đặt làm địa chỉ mặc định');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province_id' => 'required|integer',
            'province_name' => 'required|string|max:255',
            'district_id' => 'required|integer',
            'district_name' => 'required|string|max:255',
            'ward_id' => 'required|integer',
            'ward_name' => 'required|string|max:255',
            'street_address' => 'required|string',
            'postal_code' => 'nullable|string|max:255',
            'is_default' => 'nullable|boolean',
            'note' => 'nullable|string',
        ]);
    }

    private function authorizeOwner(Address $address): void
    {
        abort_unless($address->user_id === Auth::id(), 403);
    }
}


