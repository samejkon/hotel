@extends('common.admin.base')

@section('custom_css')
    @vite('resources/scss/admin/create-booking.scss')
@endsection

@section('main_contents')
    <div class="page-wrapper search-page-wrapper">
        <h2 class="title">予約情報作成</h2>
        <hr>

        <div class="form-wrapper">
            <form action="{{ route('admin.hotel.bookings.store') }}" method="post">
                @csrf
                <div style="display:flex;flex-direction:column;gap:20px;">
                    <div>
                        <label for="hotel_id">ホテル <span style="color:red;">*</span></label><br>
                        <select name="hotel_id" id="hotel_id" required>
                            <option value="">選択してください</option>
                            @foreach($hotels as $hotel)
                                <option value="{{ $hotel->hotel_id }}" {{ old('hotel_id') == $hotel->hotel_id ? 'selected' : '' }}>
                                    {{ $hotel->hotel_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('hotel_id')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_name">顧客名 <span style="color:red;">*</span></label><br>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" placeholder="顧客名を入力してください" required>
                        @error('customer_name')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_contact">顧客連絡先 <span style="color:red;">*</span></label><br>
                        <input type="text" name="customer_contact" id="customer_contact" value="{{ old('customer_contact') }}" placeholder="電話番号またはメールアドレス" required>
                        @error('customer_contact')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="checkin_time">チェックイン日時 <span style="color:red;">*</span></label><br>
                        <input type="datetime-local" name="checkin_time" id="checkin_time" value="{{ old('checkin_time') }}" required>
                        @error('checkin_time')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="checkout_time">チェックアウト日時 <span style="color:red;">*</span></label><br>
                        <input type="datetime-local" name="checkout_time" id="checkout_time" value="{{ old('checkout_time') }}" required>
                        @error('checkout_time')
                            <span style="color:red;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display:flex;gap:10px;">
                        <button type="submit" class="btn-search">作成</button>
                        <a href="{{ route('admin.hotel.bookings') }}" class="btn-search" style="background-color:#999;text-decoration:none;">キャンセル</a>
                    </div>
                </div>
            </form>
        </div>
        <hr>
    </div>
@endsection
