@extends('posts.layout')

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary">📜 Danh sách bài viết</h2>
    <a  class="btn btn-success">+ Thêm bài viết</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @if($posts->isEmpty())
        <p class="text-muted text-center mb-0">Chưa có bài viết nào 🥲</p>
        @else
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th>Tiêu đề</th>
                    <th>Nội dung</th>
                    <th width="15%" class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $index => $post)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $post->title }}</td>
                    <td>{{ Str::limit($post->content, 80) }}</td>
                    <td class="text-center">
                        <a  class="btn btn-sm btn-info text-white">Xem</a>
                        <a  class="btn btn-sm btn-warning text-white">Sửa</a>
                        <form class="d-inline"
                            onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này không?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection