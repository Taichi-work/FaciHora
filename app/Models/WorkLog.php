<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    use HasFactory;

    // 保存を許可するカラムを指定（Mass Assignment対策）
    protected $fillable = [
        'project_name',
        'work_date',
        'hours',
        'description',
    ];

    // この工数はどのユーザーのものか（MVCのMの繋がり）
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}