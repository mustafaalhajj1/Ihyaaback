<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

use App\Models\Publisher;
use App\Models\FairEdition;
use App\Models\Booth;

class FairEditionPublisher extends Model
{
    use HasFactory;

    // تأكدي أن اسم الجدول في الـ Migration هو بالجمع كما اتفقنا سابقا (plural)
    protected $table = 'fair_edition_publisher'; 

    public $timestamps = true; // يفضل تركها true لمعرفة تاريخ التسجيل، إلا إذا كنتِ متأكدة من إيقافها

    protected $fillable = [
        'fair_edition_id', // توحيد الاسم ليتناسب مع معايير لارافيل
        'publisher_id',
        'booth_id',        // يجب إضافة الـ ID الخاص بالعلاقة وليس فقط رقم الجناح
        'booth_number',    // إذا كان مجرد رقم نصي
        'status',
        'attachments',
        'contractBooking_date',
    ];

    // ================== العلاقات ==================

    public function fairEdition()
    {
        // استخدام fair_edition_id ليتناسب مع اسم الموديل والعلاقة
        return $this->belongsTo(FairEdition::class, 'fair_edition_id');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    public function booth()
    {
        return $this->belongsTo(Booth::class, 'booth_id');
    }
}