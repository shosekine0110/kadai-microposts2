<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Models\Micropost;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function microposts()
    {
        return $this->hasMany(Micropost::class);
    }

    public function loadRelationshipCounts()
    {
        $this->loadCount('microposts', 'followings', 'followers', 'favorites');
    }

    public function followings()
    {
        return $this->belongsToMany(User::class, 'user_follow', 'user_id', 'follow_id')->withTimestamps();
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'user_follow', 'follow_id', 'user_id')->withTimestamps();
    }

    public function follow(int $userId): bool
    {
        $exist = $this->is_following($userId);
        $its_me = $this->id === $userId;

        if ($exist || $its_me) {
            return false;
        }

        $this->followings()->attach($userId);
        return true;
    }

    public function unfollow(int $userId): bool
    {
        $exist = $this->is_following($userId);
        $its_me = $this->id === $userId;

        if ($exist && !$its_me) {
            $this->followings()->detach($userId);
            return true;
        }

        return false;
    }

    public function is_following(int $userId): bool
    {
        return $this->followings()->where('follow_id', $userId)->exists();
    }

    public function feedMicroposts()
    {
        $userIds = $this->followings()->pluck('users.id')->toArray();
        $userIds[] = $this->id;

        return Micropost::whereIn('user_id', $userIds);
    }

    // お気に入り機能
    public function favorites()
    {
        return $this->belongsToMany(Micropost::class, 'favorites')->withTimestamps();
    }

    public function favorite(int $micropostId): bool
    {
        if ($this->is_favoriting($micropostId)) {
            return false;
        }

        $this->favorites()->attach($micropostId);
        return true;
    }

    public function unfavorite(int $micropostId): bool
    {
        if ($this->is_favoriting($micropostId)) {
            $this->favorites()->detach($micropostId);
            return true;
        }

        return false;
    }

    public function is_favoriting($micropost): bool
    {
        $micropostId = is_int($micropost) ? $micropost : $micropost->id;

        return $this->favorites()->where('micropost_id', $micropostId)->exists();
    }
}
