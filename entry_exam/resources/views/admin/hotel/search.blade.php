<!-- base view -->
@extends('common.admin.base')

<!-- CSS per page -->
@section('custom_css')
    @vite('resources/scss/admin/search.scss')
    @vite('resources/scss/admin/result.scss')
@endsection

<!-- main containts -->
@section('main_contents')
    <div class="page-wrapper search-page-wrapper">
        <h2 class="title">検索画面</h2>
        <hr>
        <div class="search-hotel-name">
            <form action="{{ route('admin.hotel.search.result') }}" method="get">
                @csrf
                <input type="text" name="hotel_name" value="{{ old('hotel_name', $hotelName ?? '') }}" placeholder="ホテル名">
                <select name="prefecture_id" class="selection">
                    <option value="">-- 都道府県 --</option>
                    @foreach ($prefectures as $prefecture)
                        <option value="{{ $prefecture->prefecture_id }}"
                            {{ old('prefecture_id', $prefectureId ?? '') == $prefecture->prefecture_id ? 'selected' : '' }}>
                            {{ $prefecture->prefecture_name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-search">検索</button>
            </form>
            @error('hotel_name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <hr>
    </div>
    @yield('search_results')
@endsection
