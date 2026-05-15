<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'sport', 'level', 'city', 'goals', 'bio', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sentRequests()
    {
        return $this->hasMany(PartnerRequest::class, 'sender_id');
    }

    public function receivedRequests()
    {
        return $this->hasMany(PartnerRequest::class, 'receiver_id');
    }

    public function acceptedPartners()
    {
        $sentAccepted = $this->belongsToMany(User::class, 'partner_requests', 'sender_id', 'receiver_id')
            ->wherePivot('status', 'accepted');
        return $sentAccepted;
    }
}
