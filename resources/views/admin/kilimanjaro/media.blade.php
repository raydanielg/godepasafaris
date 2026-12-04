<div class="mb-4">
    <label for="coverAlt" class="form-label fw-bold">Cover image alt text</label>
    <input id="coverAlt" name="image_alt" maxlength="255" class="form-control" value="{{ old('image_alt', $package->image_alt ?? '') }}">
    @error('image_alt') <p class="small text-danger">{{ $message }}</p> @enderror
</div>
<fieldset class="mb-4">
    <legend class="h6 fw-bold">Gallery photos</legend>
    @foreach (($package->gallery ?? []) as $index => $photo)
        <img src="{{ asset($photo['image']) }}" alt="{{ $photo['alt'] ?? '' }}" class="img-fluid rounded mb-2">
        <label for="existingAlt{{ $index }}" class="form-label">Photo {{ $loop->iteration }} alt text</label>
        <input id="existingAlt{{ $index }}" name="gallery_alt[{{ $index }}]" maxlength="255" class="form-control mb-3"
            value="{{ old('gallery_alt.' . $index, $photo['alt'] ?? '') }}">
        @error('gallery_alt.' . $index) <p class="small text-danger">{{ $message }}</p> @enderror
    @endforeach
    @for ($index = 0; $index < 4; $index++)
        <div class="mb-3" data-kili-gallery-upload>
            <label for="galleryImage{{ $index }}" class="form-label">Add photo {{ $index + 1 }}</label>
            <input type="file" id="galleryImage{{ $index }}" name="gallery[{{ $index }}][image]" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
            <img class="img-fluid rounded my-2" alt="Selected photo preview" hidden>
            @error('gallery.' . $index . '.image') <p class="small text-danger">{{ $message }}</p> @enderror
            <label for="galleryAlt{{ $index }}" class="form-label mt-2">Photo description</label>
            <input id="galleryAlt{{ $index }}" name="gallery[{{ $index }}][alt]" maxlength="255" class="form-control" value="{{ old('gallery.' . $index . '.alt') }}">
            @error('gallery.' . $index . '.alt') <p class="small text-danger">{{ $message }}</p> @enderror
        </div>
    @endfor
</fieldset>
<script>
    document.querySelectorAll('[data-kili-gallery-upload]').forEach(group => {
        const field = group.querySelector('input[type="file"]');
        const preview = group.querySelector('img');
        let previewUrl;
        field.addEventListener('change', () => {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            const file = field.files[0];
            previewUrl = file ? URL.createObjectURL(file) : undefined;
            preview.hidden = !previewUrl;
            if (previewUrl) preview.src = previewUrl;
            else preview.removeAttribute('src');
        });
    });
</script>