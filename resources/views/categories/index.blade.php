@extends('layouts.app')
@section('title','Quản trị - Danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Danh mục</h4>
  <a href="{{ route('admin.categories.create') }}" class="btn btn-success">+ Thêm</a>
</div>
<div class="bg-white p-3 rounded border shadow-sm">
  <table class="table table-bordered align-middle">
    <thead><tr><th width="80">ID</th><th>Tên</th><th width="160">Thao tác</th></tr></thead>
    <tbody>
      @foreach($cats as $c)
      <tr>
        <td>{{ $c->id }}</td><td>{{ $c->name }}</td>
        <td>
          <a href="{{ route('admin.categories.edit',$c) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
          <form action="{{ route('admin.categories.destroy',$c) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Xóa</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
