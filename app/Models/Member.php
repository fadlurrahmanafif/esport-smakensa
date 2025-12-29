<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'id_user',
        'nis',
        'nama',
        'kelas',
        'foto',
        'id_game',
        'id_role_game',
        'ign',
        'id_account_game',
        'status',
        'joined_at'
    ];

    protected $casts = [
        'joined_at' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'id_game', 'id');
    }

    public function gameRole()
    {
        return $this->belongsTo(GameRole::class, 'id_role_game', 'id');
    }

    public function attendance()
    {
        return $this->hasMany(Attedance::class, 'id_member', 'id');
    }
}
