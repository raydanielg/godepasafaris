@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Blog Posts</h1>
            <p class="text-muted small mb-0">Manage your website's articles and news</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-earth px-4 rounded-pill fw-bold text-white shadow-sm" style="background-color: #8b4513;">
            <i class="fas fa-plus me-2"></i>Create New Post
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">
            <img src="{{ $guide->image('featured') }}" alt="{{ $guide->imageAlt('featured') }}" class="rounded-3" style="width:110px;height:85px;object-fit:cover">
            <div class="flex-grow-1">
                <span class="badge rounded-pill text-bg-success mb-2">Interactive guide</span>
                <h2 class="h5 fw-bold mb-1">{{ $guide->title() }}</h2>
                <p class="text-muted small mb-0">Edit the guide wording, photography and seven itineraries.</p>
            </div>
            <a href="{{ route('admin.posts.guide.edit') }}" class="btn rounded-pill px-4 fw-bold text-white" style="background:#8B4513">Edit Discover Arusha</a>
            <a href="{{ route('blog.show', 'discover-arusha') }}" target="_blank" rel="noopener" class="btn btn-outline-dark rounded-pill">View</a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header border-0 py-3 d-flex align-items-center" style="background-color: #3E2723;">
            <i class="fas fa-newspaper text-white me-2"></i>
            <h6 class="m-0 font-weight-bold text-white">All Blog Posts</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #fdfaf5;">
                        <tr class="text-uppercase small fw-bold text-muted">
                            <th class="ps-4">Post Info</th>
                            <th>Category</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    @if($post->image)
                                        <img src="{{ asset($post->image) }}" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 me-3 bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $post->title }}</div>
                                        <div class="text-muted smaller" style="font-size: 0.7rem;">{{ Str::limit($post->summary, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 smaller fw-medium" style="font-size: 0.7rem;">
                                    {{ $post->category }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted"><i class="fas fa-eye me-1"></i> {{ $post->views ?? 0 }}</small>
                            </td>
                            <td>
                                <div class="smaller text-dark" style="font-size: 0.75rem;">{{ $post->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" style="font-size: 0.7rem;">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.posts.delete', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" style="font-size: 0.7rem;">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-newspaper fa-3x text-light mb-3"></i>
                                <p class="text-muted">No blog posts found. Create your first post!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($posts->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $posts->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
