<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopController extends Controller
{
    public function __construct(
        protected Hotel $model
    ) {}

    public function index(): View
    {
        $items = $this->model->orderByDesc('hotel_id')->paginate(20);

        return view('admin.home', compact('items'));
    }
}
