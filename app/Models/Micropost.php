<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Micropost extends Model
{
    use HasFactory;

    protected $fillable = ['content'];

    /**
     * この投稿を所有するユーザー（Userモデルとのリレーション）
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * この投稿をお気に入りしているユーザー一覧（多対多リレーション）
     */
    public function favoritedUsers()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
