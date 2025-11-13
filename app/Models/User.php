<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'gender',
        'dob',
        'profile_picture',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Accessor: get full URL for profile picture.
     */
    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            if (str_starts_with($this->profile_picture, 'profile_pictures/')) {
                return asset($this->profile_picture);
            }
            return asset('storage/' . $this->profile_picture);
        }
        return asset('images/default-profile.png');
    }

    /**
     * Mutator: kapag sinet ang password, auto-hash.
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            // Avoid double hash
            if (Hash::needsRehash($value)) {
                $this->attributes['password'] = Hash::make($value);
            } else {
                $this->attributes['password'] = $value;
            }
        }
    }

    /**
     * Override default password reset notification:
     * Instead of sending reset link, send random password.
     */
    public function sendPasswordResetNotification($token)
    {
        $randomPassword = Str::random(10);
        $this->password = $randomPassword; // auto-hash via mutator
        $this->save();

        Mail::send([], [], function ($message) use ($randomPassword) {
            $message->to($this->email)
                ->subject('Your New Password')
                ->html("
                    <h2>Hello {$this->name},</h2>
                    <p>Your new login password is:</p>
                    <p><b>{$randomPassword}</b></p>
                    <p>Please change this password after login for security purposes.</p>
                    <br><p>Regards,<br>PARMU</p>
                ");
        });
    }
}
