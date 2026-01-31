<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'start_date',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function getStatusTextAttribute()
    {
        return [
            'new' => 'Новая',
            'in_progress' => 'Идет обучение',
            'completed' => 'Обучение завершено',
        ][$this->status] ?? $this->status;
    }

    public function getPaymentMethodTextAttribute()
    {
        return [
            'cash' => 'Наличными',
            'phone_transfer' => 'Переводом по телефону',
        ][$this->payment_method] ?? $this->payment_method;
    }

    public function canAddReview()
    {
        return $this->status === 'completed' && !$this->review;
    }
}
