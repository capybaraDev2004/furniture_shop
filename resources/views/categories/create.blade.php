@extends('layouts.app')
@section('title','Thêm danh mục')

@section('content')
<div class="bg-white p-3 rounded border shadow-sm">
  <form action="{{ route('admin.categories.store') }}" method="POST">@csrf
    <div class="mb-3">
      <label class="form-label">Tên danh mục</label>
      <input name="name" class="form-control" required>
    </div>
    <button class="btn btn-primary">Lưu</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Hủy</a>
  </form>
</div>
@endsection
