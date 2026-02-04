<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotel extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $primaryKey = 'hotel_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'hotel_name',
        'prefecture_id',
        'file_path',
    ];

    /**
     * Relationship: Hotel belongs to a Prefecture
     *
     * @return BelongsTo
     */
    public function prefecture(): BelongsTo
    {
        return $this->belongsTo(Prefecture::class, 'prefecture_id', 'prefecture_id');
    }

    /**
     * Search hotels by name
     */
    public static function getHotelListByName(string $hotelName)
    {
        return self::where('hotel_name', 'LIKE', '%' . $hotelName . '%')
            ->with('prefecture')
            ->paginate(20);
    }

    /**
     * Search hotels by multiple criteria
     *
     * @param string|null $hotelName
     * @param int|null $prefectureId
     */
    public static function searchHotels(?string $hotelName = null, ?int $prefectureId = null)
    {
        return self::when(
            $hotelName,
            fn($q) =>
            $q->where('hotel_name', 'LIKE', "%{$hotelName}%")
        )
            ->when(
                $prefectureId,
                fn($q) =>
                $q->where('prefecture_id', $prefectureId)
            )
            ->with('prefecture')
            ->get();
    }

    /**
     * Override serializeDate method to customize date format
     *
     * @param  \DateTimeInterface  $date
     * @return string
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
