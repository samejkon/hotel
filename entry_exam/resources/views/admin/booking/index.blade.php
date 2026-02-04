@extends('common.admin.base')

@section('custom_css')
    @vite('resources/scss/admin/booking.scss')
@endsection

@section('main_contents')
    <div class="page-wrapper">
        <h2 class="title">予約情報検索</h2>
        <hr>

        <div class="form-wrapper">
            <form action="{{ route('admin.hotel.bookings.search') }}" method="get">
                @csrf
                <div class="">
                    <div>
                        <label>顧客名</label><br>
                        <input type="text" name="customer_name" value="{{ request('customer_name') }}" placeholder="顧客名">
                    </div>

                    <div>
                        <label>顧客連絡先</label><br>
                        <input type="text" name="customer_contact" value="{{ request('customer_contact') }}" placeholder="電話番号・メール">
                    </div>

                    <div>
                        <label>チェックイン（開始）</label><br>
                        <input type="datetime-local" name="checkin_from" value="{{ request('checkin_from') }}">
                    </div>

                    <div>
                        <label>チェックイン（終了）</label><br>
                        <input type="datetime-local" name="checkin_to" value="{{ request('checkin_to') }}">
                    </div>

                    <div>
                        <label>チェックアウト（開始）</label><br>
                        <input type="datetime-local" name="checkout_from" value="{{ request('checkout_from') }}">
                    </div>

                    <div>
                        <label>チェックアウト（終了）</label><br>
                        <input type="datetime-local" name="checkout_to" value="{{ request('checkout_to') }}">
                    </div>

                    <div style="align-self:end">
                        <button type="submit" class="btn-search">検索</button>
                    </div>
                </div>
            </form>
        </div>
        <hr>

        <div class="">
            <div class="">
                <h3 class="title">予約リスト</h3>
                <a href="{{ route('admin.hotel.bookings.create') }}" class="btn-search">新規作成</a>
            </div>

            @if(isset($bookings) && $bookings->isNotEmpty())
                <table class="table">
                    <thead>
                        <tr>
                            <th>顧客名</th>
                            <th>顧客連絡先</th>
                            <th>チェックイン日時</th>
                            <th>チェックアウト日時</th>
                            <th>予約日時</th>
                            <th>情報更新日時</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>{{ $b->customer_name }}</td>
                                <td>{{ $b->customer_contact }}</td>
                                <td>{{ optional($b->checkin_time)->format('Y-m-d H:i') }}</td>
                                <td>{{ optional($b->checkout_time)->format('Y-m-d H:i') }}</td>
                                <td>{{ $b->created_at?->format('Y-m-d H:i') }}</td>
                                <td>{{ $b->updated_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.hotel.bookings.edit', $b->booking_id) }}" class="btn-search" style="padding:5px 10px;font-size:12px;text-decoration:none;">編集</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $bookings->links('admin.pagination') }}
                </div>
            @else
                <p>検索結果がありません</p>
            @endif
        </div>
    </div>
@endsection
