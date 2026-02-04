@extends('admin.hotel.search')

@section('search_results')
    <div class="page-wrapper search-page-wrapper">
        <div class="search-result">
            <h3 class="search-result-title">検索結果</h3>
            @if ($hotelList->isNotEmpty())
                <table class="shopsearchlist_table">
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
                        @foreach($hotelList as $hotel)
                            <tr style="background-color:#BDF1FF">
                                <td>
                                    <a href="{{ route('admin.hotel.detail', $hotel->hotel_id) }}" target="_blank">{{ $hotel->hotel_name }}</a>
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
                <div class="pagination-wrapper">
                    {{ $hotelList->links('admin.pagination') }}
                </div>
            @else
                <p>検索結果がありません</p>
            @endif
        </div>
    </div>
@endsection
