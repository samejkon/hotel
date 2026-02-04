<!-- base view -->
@extends('common.admin.base')

<!-- CSS per page -->
@section('custom_css')
    @vite('resources/scss/admin/create-hotel.scss')
@endsection

<!-- main containts -->
@section('main_contents')
    <div class="page-wrapper search-page-wrapper">
        <h2 class="title">新規ホテル登録</h2>
        <hr>
    </div>
    <div class="form-wrapper">
        <form class="hotel-form" method="POST" action="{{ route('admin.hotel.store') }}" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="form-group">
                <label for="hotel_name">Hotel name</label>
                <input type="text" id="hotel_name" name="hotel_name" value="{{ old('hotel_name') }}" placeholder="Enter hotel name">
                @error('hotel_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="prefecture_id">Prefecture</label>
                <select id="prefecture_id" name="prefecture_id">
                    <option value="">-- Select prefecture --</option>
                    @foreach ($prefectures as $prefecture)
                        <option value="{{ $prefecture->prefecture_id }}"
                            {{ old('prefecture_id') == $prefecture->prefecture_id ? 'selected' : '' }}>
                            {{ $prefecture->prefecture_name }}
                        </option>
                    @endforeach
                </select>
                @error('prefecture_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="file_path">Hotel image</label>
                <div class="image-upload-container">
                    <div class="file-input-wrapper">
                        <input type="file" id="file_path" name="file_path" accept="image/*" class="file-input">
                        <label for="file_path" class="file-input-label">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="17 8 12 3 7 8"></polyline>
                                <line x1="12" y1="3" x2="12" y2="15"></line>
                            </svg>
                            <span>Choose image</span>
                        </label>
                    </div>
                    <div id="preview_container" class="image-preview-container" style="display: none;">
                        <div class="preview-image-wrapper">
                            <img id="preview_image" alt="Hotel image preview" class="preview-thumbnail">
                            <button type="button" id="preview_clear_btn" class="preview-clear-btn" title="Remove image">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @error('file_path')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Image Zoom Modal -->
            <div id="image_modal" class="image-modal" style="display: none;">
                <div class="modal-overlay"></div>
                <div class="modal-content">
                    <div class="modal-image-wrapper">
                        <img id="modal_image" alt="Hotel image zoom preview" class="modal-image">
                        <button type="button" class="modal-close-btn" aria-label="Close image preview">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Create hotel
                </button>
            </div>
        </form>

    </div>
    @yield('search_results')
@endsection

@section('page_js')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput       = document.getElementById('file_path');
    const previewContainer= document.getElementById('preview_container');
    const previewImage    = document.getElementById('preview_image');
    const previewClearBtn = document.getElementById('preview_clear_btn');

    const imageModal      = document.getElementById('image_modal');
    const modalImage      = document.getElementById('modal_image');
    const modalOverlay    = imageModal.querySelector('.modal-overlay');
    const modalCloseBtn   = imageModal.querySelector('.modal-close-btn');

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];

        if (!file || !file.type.startsWith('image/')) {
            previewContainer.style.display = 'none';
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            previewImage.src = event.target.result;
            previewContainer.style.display = 'flex';
        };
        reader.readAsDataURL(file);
    });

    previewClearBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        fileInput.value = '';
        previewContainer.style.display = 'none';
        previewImage.src = '';
    });

    previewImage.addEventListener('click', () => {
        modalImage.src = previewImage.src;
        imageModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });

    const closeModal = () => {
        imageModal.style.display = 'none';
        modalImage.src = '';
        document.body.style.overflow = '';
    };

    modalOverlay.addEventListener('click', closeModal);

    modalCloseBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && imageModal.style.display === 'flex') {
            closeModal();
        }
    });
});
</script>
@endsection

