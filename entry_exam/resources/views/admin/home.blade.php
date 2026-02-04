<!-- base view -->
@extends('common.admin.base')

<!-- CSS per page -->
@section('custom_css')
    @vite('resources/scss/admin/home.scss')
@endsection

<!-- main contents -->
@section('main_contents')
    <div class="page-wrapper">
        <h2 class="title">検索画面</h2>
        <hr>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="top-hotel">
            @if ($items->count() > 0)
                <table class="table-result">
                    <tbody>
                        <tr>
                            <td nowrap="" id="hotel_name">
                                ホテル名
                            </td>
                            <td nowrap="" id="pref">
                                都道府県
                            </td>
                            <td nowrap="" id="created_at">
                                登録日
                            </td>
                            <td nowrap="" id="updated_at">
                                更新日
                            </td>
                            <td class="btn_center" id="edit"></td>
                            <td class="btn_center" id="delete"></td>
                        </tr>
                        @foreach ($items as $hotel)
                            <tr style="background-color:#BDF1FF">
                                <td>
                                    <a href="{{ route('admin.hotel.detail', $hotel->hotel_id) }}"
                                        target="_blank">{{ $hotel->hotel_name }}</a>
                                </td>
                                <td>
                                    {{ $hotel->prefecture->prefecture_name ?? 'N/A' }}
                                </td>
                                <td>
                                    {{ $hotel->created_at->format('Y-m-d H:i') }}
                                </td>
                                <td>
                                    {{ $hotel->updated_at->format('Y-m-d H:i') }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.hotel.edit', $hotel->hotel_id) }}" class="btn-edit">編集</a>
                                </td>
                                <td>
                                    <form id="delete-form-{{ $hotel->hotel_id }}" action="{{ route('admin.hotel.delete', $hotel->hotel_id) }}" method="post" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete" data-form-id="delete-form-{{ $hotel->hotel_id }}">削除</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @include('admin.partials.delete_confirm')
                @if ($items->hasPages())
                    <div class="pagination-wrapper">
                        {{ $items->links('admin.pagination') }}
                    </div>
                @endif
            @else
                <p>検索結果がありません</p>
            @endif
        </div>
    </div>
@endsection
