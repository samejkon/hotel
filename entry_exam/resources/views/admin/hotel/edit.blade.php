@extends('common.admin.base')

@section('custom_css')
    @vite('resources/scss/admin/create-hotel.scss')
@endsection

@section('main_contents')
    <div class="page-wrapper search-page-wrapper">
        <h2 class="title">ホテル編集</h2>
        <hr>
    </div>

    <div class="form-wrapper">
        <form class="hotel-form" method="POST" action="{{ route('admin.hotel.update', $hotel->hotel_id) }}"
            enctype="multipart/form-data">
            @csrf
            @method('POST')

            <div class="form-group">
                <label for="hotel_name">Hotel name</label>
                <input type="text" id="hotel_name" name="hotel_name" value="{{ old('hotel_name', $hotel->hotel_name) }}">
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
                            {{ old('prefecture_id', $hotel->prefecture_id) == $prefecture->prefecture_id ? 'selected' : '' }}>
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
                        <label for="file_path" class="file-input-label"><span>Choose image</span></label>
                    </div>

                    <div id="preview_container" class="image-preview-container"
                        style="{{ $hotel->file_path ? 'display:flex' : 'display:none' }}">
                        <div class="preview-image-wrapper">
                            <img id="preview_image"
                                src="{{ $hotel->file_path ? asset('storage/' . $hotel->file_path) : '' }}"
                                class="preview-thumbnail">
                            <button type="button" id="preview_clear_btn" class="preview-clear-btn">✕</button>
                        </div>
                    </div>
                </div>
                @error('file_path')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update hotel</button>
            </div>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('file_path');
        const previewContainer = document.getElementById('preview_container');
        const previewImage = document.getElementById('preview_image');
        const clearBtn = document.getElementById('preview_clear_btn');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'flex';
                }
                reader.readAsDataURL(file);
            }
        });

        clearBtn.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.style.display = 'none';
            previewImage.src = '';
        });
    </script>
@endsection
