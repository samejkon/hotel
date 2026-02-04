@extends('common.admin.base')

@section('custom_css')
    @vite('resources/scss/admin/detail-hotel.scss')
@endsection

@section('main_contents')
    <div class="page-wrapper detail-page-wrapper">
        <div class="detail-header">
            <h2 class="title">ホテル詳細</h2>
            <div class="detail-actions">
                <a href="{{ route('admin.hotel.edit', $hotel->hotel_id) }}" class="btn btn-primary">編集</a>
                <form id="delete-form-{{ $hotel->hotel_id }}" action="{{ route('admin.hotel.delete', $hotel->hotel_id) }}" method="post" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger btn-delete" data-form-id="delete-form-{{ $hotel->hotel_id }}">削除</button>
                </form>
            </div>
        </div>
        <hr>

        <div class="detail-content">
            <div class="detail-section">
                <h3 class="section-title">基本情報</h3>
                <div class="detail-card">
                    <div class="detail-row">
                        <div class="detail-label">ホテル名</div>
                        <div class="detail-value">
                            {{ $hotel->hotel_name }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">都道府県</div>
                        <div class="detail-value">
                            {{ $hotel->prefecture->prefecture_name ?? 'N/A' }}
                        </div>
                    </div>

                    @if ($hotel->file_path)
                        <div class="detail-row">
                            <div class="detail-label">ホテル画像</div>
                            <div class="detail-value">
                                <div class="image-display-container">
                                    <img src="{{ asset('assets/img/' . $hotel->file_path) }}" alt="{{ $hotel->hotel_name }}"
                                        class="detail-image">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="detail-row">
                        <div class="detail-label">登録日</div>
                        <div class="detail-value">
                            {{ $hotel->created_at->format('Y-m-d H:i') }}
                        </div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label">更新日</div>
                        <div class="detail-value">
                            {{ $hotel->updated_at->format('Y-m-d H:i') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include('admin.partials.delete_confirm')
    <style>
        .detail-page-wrapper {
            padding: 20px;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .detail-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .delete-form {
            display: inline;
        }

        .detail-content {
            margin-top: 30px;
        }

        .detail-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            margin-left: 280px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        .detail-card {
            margin-left: 280px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
        }

        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            min-width: 150px;
            font-weight: bold;
            color: #555;
            flex-shrink: 0;
        }

        .detail-value {
            flex: 1;
            color: #333;
            word-break: break-word;
        }

        .image-display-container {
            display: flex;
            justify-content: flex-start;
        }

        .detail-image {
            max-width: 300px;
            max-height: 300px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }
    </style>
@endsection
