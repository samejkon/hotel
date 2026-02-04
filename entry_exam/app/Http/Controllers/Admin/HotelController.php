<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateHotelRequest;
use App\Http\Requests\EditHotelRequest;
use App\Http\Requests\SearchHotelRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Hotel;
use App\Models\Prefecture;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\RedirectResponse;

class HotelController extends Controller
{
    /**
     * Constructor
     *
     * @param  Prefecture $prefectureModel
     */
    public function __construct(
        protected Prefecture $prefectureModel,
        protected Hotel $model,
    ) {}

    /**
     * Show the hotel search form.
     *
     * @return \Illuminate\View\View
     */
    public function search(): View
    {
        $prefectures = $this->prefectureModel->all();

        return view('admin.hotel.search', compact('prefectures'));
    }

    /**
     * Search hotels by name.
     *
     * @param SearchHotelRequest $request
     * @return \Illuminate\View\View
     */
    public function searchResult(SearchHotelRequest $request): View
    {
        $data = $request->validated();
        $prefectures = $this->prefectureModel->all();

        $query = $this->model->query()
            ->when($data['hotel_name'], function ($q, $hotel_name) {
                $q->where('hotel_name', 'like', '%' . $hotel_name . '%');
            })
            ->when($data['prefecture_id'], function ($q, $prefecture_id) {
                $q->where('prefecture_id', $prefecture_id);
            });

        $hotelList = $query->paginate(15);

        return view('admin.hotel.result', [
            'hotelList' => $hotelList,
            'prefectures' => $prefectures,
            'hotelName'     => $data['hotel_name'] ?? null,
            'prefectureId'  => $data['prefecture_id'] ?? null,
        ]);
    }

    /**
     * Show the hotel detail page.
     *
     * @return \Illuminate\View\View
     */
    public function detail($id): View
    {
        $hotel = Hotel::findOrFail($id);

        return view('admin.hotel.detail', compact('hotel'));
    }

    /**
     * Show the hotel create form.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $prefectures = $this->prefectureModel->all();

        return view('admin.hotel.create', compact('prefectures'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\CreateHotelRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CreateHotelRequest $request): RedirectResponse
    {
        $hotel = new Hotel();

        $hotel->fill(
            $request->safe()->only([
                'hotel_name',
                'prefecture_id',
            ])
        );

        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');

            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('assets/img/hoteltype');

            $file->move($destinationPath, $filename);

            $hotel->file_path = 'assets/img/hoteltype/' . $filename;
        }

        $hotel->save();

        return redirect()->route('admin.top')->with('success', 'ホテルが正常に作成されました.');
    }


    public function edit($id): View
    {
        $hotel = Hotel::findOrFail($id);
        $prefectures = $this->prefectureModel->all();

        return view('admin.hotel.edit', compact('hotel', 'prefectures'));
    }

    /**
     * Update hotel information.
     *
     * @param EditHotelRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(EditHotelRequest $request, int $id): RedirectResponse
    {
        $hotel = Hotel::findOrFail($id);

        $hotel->fill($request->only([
            'hotel_name',
            'prefecture_id',
        ]));


        if ($request->hasFile('file_path')) {

            if ($hotel->file_path && file_exists(public_path($hotel->file_path))) {
                unlink(public_path($hotel->file_path));
            }

            $file = $request->file('file_path');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(
                public_path('assets/img/hoteltype'),
                $filename
            );

            $hotel->file_path = 'hoteltype/' . $filename;
        }

        $hotel->save();

        return redirect()->route('admin.top')->with('success', 'ホテルが正常に更新されました。');
    }

    /**
     * Delete a hotel.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(Request $request, $id): RedirectResponse
    {
        $hotel = Hotel::findOrFail($id);

        if ($hotel->file_path && Storage::disk('public')->exists($hotel->file_path)) {
            Storage::disk('public')->delete($hotel->file_path);
        }

        $hotel->delete();

        return redirect()->route('admin.top')->with('success', 'ホテルが正常に削除されました。');
    }
}
