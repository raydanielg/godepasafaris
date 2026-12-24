@extends('layouts.admin')

@section('title', 'Edit Discover Arusha')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Edit Discover Arusha</h1>
            <p class="text-muted mb-0">Change the guide's wording, photography and itinerary details, including the main blog background, without editing code.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-dark rounded-pill" href="{{ route('blog.show', 'discover-arusha') }}" target="_blank" rel="noopener">View guide <i class="fas fa-external-link-alt ms-1"></i></a>
            <a class="btn btn-light border rounded-pill" href="{{ route('admin.posts') }}">Back to Blog Posts</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Check these fields before saving:</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.posts.guide.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="alert alert-info">
            Replace only photos you have permission to publish. Keep locations, captions and alternative text accurate. Existing photos remain until replaced or reset; select just a few replacements per save if the server's total upload limit is reached. This editor preserves the map, itinerary switching, page structure and stadium access disclaimer.
        </div>

        <h2 class="h5 fw-bold mb-3">Photo library ({{ count($photoFields) }} positions)</h2>
        <div class="row g-3 mb-5">
            @foreach($photoFields as $key => $field)
                <div class="col-md-6 col-xl-4">
                    <section class="card rounded-4 h-100 shadow-sm border-0 overflow-hidden">
                        <img class="w-100" style="height:150px;object-fit:cover" loading="lazy" src="{{ $guide->image($key) }}" alt="{{ $guide->imageAlt($key) }}">
                        <div class="card-body">
                            <h3 class="h6 fw-bold">{{ $field['label'] }}</h3>
                            <label class="form-label small fw-bold" for="photo-{{ $key }}">Replace photo</label>
                            <input class="form-control mb-2" name="photos[{{ $key }}]" id="photo-{{ $key }}" type="file" accept="image/jpeg,image/png,image/gif,image/webp">
                            <small class="text-muted d-block mb-3">JPEG, PNG, GIF or WebP. Up to 4 MB per file.</small>
                            <label class="form-label small fw-bold" for="alt-{{ $key }}">Accurate image description</label>
                            <input type="text" class="form-control" name="alt[{{ $key }}]" id="alt-{{ $key }}" maxlength="300" required value="{{ old('alt.'.$key, $guide->imageAlt($key)) }}">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="reset[{{ $key }}]" value="1" id="reset-{{ $key }}">
                                <label class="form-check-label small" for="reset-{{ $key }}">Restore original photo and description on save</label>
                            </div>
                        </div>
                    </section>
                </div>
            @endforeach
        </div>

        <h2 class="h5 fw-bold mb-3">Guide text and itineraries</h2>
        <p class="text-muted small">Open a section to edit the words shown to visitors. Text is plain text (HTML is displayed literally). Leave unchanged fields as they are; the seven existing itinerary choices retain their one- and two-day structure.</p>
        @foreach($textFields as $group => $fields)
            <details class="card shadow-sm border-0 rounded-4 mb-3" @if($loop->first) open @endif>
                <summary class="card-header bg-white fw-bold p-3 rounded-4">{{ $group }} <span class="text-muted fw-normal">({{ $fields->count() }} fields)</span></summary>
                <div class="card-body p-3 p-md-4">
                    @foreach($fields as $key => $field)
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="field-{{ $key }}">{{ $field['label'] }}</label>
                            @if($field['max'] <= 300)
                                <input type="text" class="form-control" id="field-{{ $key }}" name="text[{{ $key }}]" maxlength="{{ $field['max'] }}" required value="{{ old('text.'.$key, $guide->text($key)) }}">
                            @else
                                <textarea class="form-control" rows="3" id="field-{{ $key }}" name="text[{{ $key }}]" maxlength="{{ $field['max'] }}" required>{{ old('text.'.$key, $guide->text($key)) }}</textarea>
                            @endif
                        </div>
                    @endforeach
                </div>
            </details>
        @endforeach

        <div class="sticky-bottom bg-white border rounded-4 shadow-sm p-3 mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <p class="small text-muted mb-0">Save updates to the guide. Its URL remains unchanged.</p>
            <button type="submit" class="btn rounded-pill px-4 text-white fw-bold" style="background:#8B4513">Save Discover Arusha <i class="fas fa-save ms-2"></i></button>
        </div>
    </form>
</div>
@endsection
