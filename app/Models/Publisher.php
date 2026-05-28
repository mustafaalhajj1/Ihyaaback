<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Book;
use App\Models\Booth;
use App\Models\User;
use App\Models\FairEdition;


class Publisher extends Model
{
    use HasFactory;

    protected $table = 'publishers';
    
    public $timestamps = false;

    protected $fillable = [
        'description',
        'english_name',
        'arabic_name',
        'license_number',
        'email'
    ];

    // ================== العلاقات الاحترافية ==================

    /**
     * دار النشر يتبع لها العديد من الكتب (علاقة متعدد إلى متعدد)
     */
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'publisher_book', 'publisher_id', 'book_id');
    }

    /**
     * دار النشر يمكن أن تحجز جناحاً أو أكثر داخل المعرض (مهم جداً للخريطة التفاعلية)
     */
    public function booths(): HasMany
    {
        return $this->hasMany(Booth::class, 'publisher_id');
    }

    /**
     * المستخدمين المرتبطين بإدارة دار النشر
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_publisher', 'publisher_id', 'user_id')
                    ->withPivot('assignment_date');
    }

    /**
     * دورات المعرض التي شاركت بها دار النشر
     */
    public function fairEditions(): BelongsToMany
    {
        return $this->belongsToMany(FairEdition::class, 'fair_edition_publisher', 'publisher_id', 'edition_id')
                    ->withPivot('status', 'attachments');
    }
}