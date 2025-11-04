@extends('tasks.layout')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="card shadow-sm">
    <form action="{{ route('tasks.index') }}" method="GET" class="filter-bar d-flex align-items-center gap-2 p-3">
        <input type="text" name="search" class="form-control" placeholder="🔍 Tìm kiếm task..." value="{{ request('search') }}">
        <a href="{{ route('posts.index') }}" method="GET" class="btn btn-sm btn-info text-white">bài viết</a>
        <select name="status" class="form-select">
            <option value="">-- Lọc theo trạng thái --</option>
            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Chưa làm</option>
            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Đang làm</option>
            <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Đã làm</option>
        </select>

        <select name="sort" class="form-select">
            <option value="">-- Sắp xếp theo --</option>
            <option value="due_date_asc" {{ request('sort') == 'due_date_asc' ? 'selected' : '' }}>Hạn chót tăng dần</option>
            <option value="due_date_desc" {{ request('sort') == 'due_date_desc' ? 'selected' : '' }}>Hạn chót giảm dần</option>
            <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Mới nhất</option>
            <option value="created_at_asc" {{ request('sort') == 'created_at_asc' ? 'selected' : '' }}>Cũ nhất</option>
        </select>

        <button type="submit" class="btn btn-primary">Lọc</button>
    </form>


    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách công việc</h5>
        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">+ Thêm Task</a>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 400px;">Công việc</th>
                    <th style="width: 80px;">Hạn chót</th>
                    <th style="width: 75px;" class="text-center">Trạng thái</th>
                    <th style="width: 105px;" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{$task->id}}</td>
                    <td>{{$task->description}}</td>
                    <td>{{$task->due_date}}</td>
                    <td class="text-center">
                        @switch($task->status)
                        @case(0)
                        <span class="badge bg-primary">Chưa làm</span>
                        @break
                        @case(1)
                        <span class="badge bg-warning">Đang làm</span>
                        @break
                        @case(2)
                        <span class="badge bg-success">Đã làm</span>
                        @break
                        @default
                        <span class="badge bg-success">Chưa làm</span>
                        @endswitch
                    </td>
                    <td class="text-center">
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info text-white">Xem</a>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa công việc này không?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" align="center">Hiện tại chưa có task nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div>
            {{ $tasks->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
</div>
@endsection