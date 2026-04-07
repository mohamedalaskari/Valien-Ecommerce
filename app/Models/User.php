<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Concerns\HasRelationships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRelationships, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = ['password', 'remember_token'];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'password'          => 'hashed',

            'notify_email_marketing'    => 'boolean',
            'notify_sms_marketing'      => 'boolean',
            'notify_whatsapp_marketing' => 'boolean',
        ];
    }






    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function otps()
    {
        return $this->hasMany(OTP::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
    public function wishlistProducts()
    {
        return $this->belongsToMany(Product::class, 'wishlist', 'user_id', 'product_id')
            ->withTimestamps();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function aiQueries()
    {
        return $this->hasMany(AiQuery::class);
    }

    public function returns()
    {
        return $this->hasMany(Returns::class);
    }
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function defaultAddress()
    {
        return $this->hasOne(Address::class)->where('is_default', true);
    }



    public function feeds()
    {
        return $this->hasMany(Feed::class);
    }

    public function spinRewards()
    {
        return $this->hasMany(SpinReward::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function ticketMessages()
    {
        return $this->hasMany(TicketMessage::class);
    }
    // app/Models/User.php

    public function getProfileCompletionPercentage()
    {
        $fields = [
            'name' => !empty($this->name),
            'email' => !empty($this->email),
            'phone' => !empty($this->phone),
            'birthday' => !empty($this->birthday),
            'gender' => !empty($this->gender),
        ];

        $completedFields = array_filter($fields);
        $percentage = (count($completedFields) / count($fields)) * 100;

        return round($percentage);
    }
}
