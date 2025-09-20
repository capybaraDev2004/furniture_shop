@extends('layouts.app')

@section('title', 'Địa chỉ của tôi')

@section('content')
<div class="container">
  <div class="row">
    <div class="col-lg-6">
      <h3 class="mb-3">Địa chỉ đã lưu</h3>
      <div class="list-group mb-4">
        @forelse($addresses as $addr)
          <div class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">{{ $addr->full_name }} - {{ $addr->phone }}</div>
              <div>{{ $addr->street_address }}, {{ $addr->ward_name }}, {{ $addr->district_name }}, {{ $addr->province_name }} {{ $addr->postal_code }}</div>
              @if($addr->note)
                <small class="text-muted">Ghi chú: {{ $addr->note }}</small>
              @endif
            </div>
            @if($addr->is_default)
              <span class="badge bg-success rounded-pill">Mặc định</span>
            @endif
          </div>
          <div class="d-flex gap-2 mt-2">
            <form action="{{ route('addresses.set-default', $addr) }}" method="POST" class="d-inline">
              @csrf
              @method('PATCH')
              <button type="submit" class="btn btn-outline-success btn-sm" {{ $addr->is_default ? 'disabled' : '' }}>Đặt mặc định</button>
            </form>
            <form action="{{ route('addresses.destroy', $addr) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa địa chỉ này?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
            </form>
          </div>
        @empty
          <div class="alert alert-info">Bạn chưa có địa chỉ nào.</div>
        @endforelse
      </div>
    </div>
    <div class="col-lg-6">
      <h3 class="mb-3">Thêm địa chỉ mới</h3>
      <form action="{{ route('addresses.store') }}" method="POST" class="card card-body">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Họ tên</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tỉnh/Thành</label>
            <select name="province_id" id="province" class="form-control" required>
              <option value="">Chọn tỉnh/thành</option>
            </select>
            <input type="hidden" name="province_name" id="province_name">
          </div>
          <div class="col-md-6">
            <label class="form-label">Quận/Huyện</label>
            <select name="district_id" id="district" class="form-control" required disabled>
              <option value="">Chọn quận/huyện</option>
            </select>
            <input type="hidden" name="district_name" id="district_name">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phường/Xã</label>
            <select name="ward_id" id="ward" class="form-control" required disabled>
              <option value="">Chọn phường/xã</option>
            </select>
            <input type="hidden" name="ward_name" id="ward_name">
          </div>
          <div class="col-12">
            <label class="form-label">Địa chỉ chi tiết</label>
            <textarea name="street_address" class="form-control" rows="2" required></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Mã bưu chính</label>
            <input type="text" name="postal_code" id="postal_code" class="form-control" readonly>
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" value="1" id="is_default" name="is_default">
              <label class="form-check-label" for="is_default">Đặt làm mặc định</label>
            </div>
          </div>
          <div class="col-12">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" class="form-control" rows="2"></textarea>
          </div>
        </div>
        <div class="text-end mt-3">
          <button class="btn btn-success" type="submit"><i class="fas fa-save me-2"></i>Lưu địa chỉ</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load provinces on page load
    loadProvinces();
    
    // Province change event
    document.getElementById('province').addEventListener('change', function() {
        const provinceId = this.value;
        const provinceName = this.options[this.selectedIndex].text;
        
        document.getElementById('province_name').value = provinceName;
        
        if (provinceId) {
            loadDistricts(provinceId);
            document.getElementById('district').disabled = false;
        } else {
            document.getElementById('district').disabled = true;
            document.getElementById('ward').disabled = true;
            document.getElementById('district').innerHTML = '<option value="">Chọn quận/huyện</option>';
            document.getElementById('ward').innerHTML = '<option value="">Chọn phường/xã</option>';
        }
        
        // Reset postal code
        document.getElementById('postal_code').value = '';
    });
    
    // District change event
    document.getElementById('district').addEventListener('change', function() {
        const districtId = this.value;
        const districtName = this.options[this.selectedIndex].text;
        
        document.getElementById('district_name').value = districtName;
        
        if (districtId) {
            loadWards(districtId);
            document.getElementById('ward').disabled = false;
        } else {
            document.getElementById('ward').disabled = true;
            document.getElementById('ward').innerHTML = '<option value="">Chọn phường/xã</option>';
        }
        
        // Reset postal code
        document.getElementById('postal_code').value = '';
    });
    
    // Ward change event
    document.getElementById('ward').addEventListener('change', function() {
        const wardId = this.value;
        const wardName = this.options[this.selectedIndex].text;
        
        document.getElementById('ward_name').value = wardName;
        
        if (wardId) {
            loadPostalCode(wardId);
        } else {
            document.getElementById('postal_code').value = '';
        }
    });
});

// Load provinces from API
async function loadProvinces() {
    try {
        const response = await fetch('https://provinces.open-api.vn/api/');
        const provinces = await response.json();
        
        const select = document.getElementById('province');
        provinces.forEach(province => {
            const option = document.createElement('option');
            option.value = province.code;
            option.textContent = province.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Lỗi khi tải danh sách tỉnh:', error);
    }
}

// Load districts by province
async function loadDistricts(provinceId) {
    try {
        const response = await fetch(`https://provinces.open-api.vn/api/p/${provinceId}?depth=2`);
        const data = await response.json();
        
        const select = document.getElementById('district');
        select.innerHTML = '<option value="">Chọn quận/huyện</option>';
        
        data.districts.forEach(district => {
            const option = document.createElement('option');
            option.value = district.code;
            option.textContent = district.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Lỗi khi tải danh sách quận/huyện:', error);
    }
}

// Load wards by district
async function loadWards(districtId) {
    try {
        const response = await fetch(`https://provinces.open-api.vn/api/d/${districtId}?depth=2`);
        const data = await response.json();
        
        const select = document.getElementById('ward');
        select.innerHTML = '<option value="">Chọn phường/xã</option>';
        
        data.wards.forEach(ward => {
            const option = document.createElement('option');
            option.value = ward.code;
            option.textContent = ward.name;
            select.appendChild(option);
        });
    } catch (error) {
        console.error('Lỗi khi tải danh sách phường/xã:', error);
    }
}

// Load postal code by ward
async function loadPostalCode(wardId) {
    try {
        const response = await fetch(`https://provinces.open-api.vn/api/w/${wardId}`);
        const ward = await response.json();
        
        // Sử dụng mã bưu chính từ API hoặc tạo mã giả lập
        const postalCode = ward.postal_code || generatePostalCode(ward.code);
        document.getElementById('postal_code').value = postalCode;
    } catch (error) {
        console.error('Lỗi khi tải mã bưu chính:', error);
        // Tạo mã bưu chính giả lập dựa trên mã phường/xã
        document.getElementById('postal_code').value = generatePostalCode(wardId);
    }
}

// Generate postal code based on ward code
function generatePostalCode(wardCode) {
    // Mã bưu chính thường có 5-6 chữ số, bắt đầu bằng mã tỉnh
    if (wardCode && wardCode.length >= 6) {
        return wardCode.substring(0, 6);
    }
    return wardCode || '';
}
</script>
@endpush


