@extends('layouts.app')
@section('title','Sửa danh mục')

@section('content')
<div class="bg-white p-3 rounded border shadow-sm">
  <form action="{{ route('admin.categories.update',$category) }}" method="POST">@csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Tên danh mục</label>
      <input name="name" class="form-control" value="{{ $category->name }}" required>
    </div>
    <button class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Hủy</a>
  </form>
</div>
@endsection
