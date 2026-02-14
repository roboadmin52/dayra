<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'feedback_token_id',
        'rating_overall',
        'rating_cleanliness',
        'rating_staff',
        'rating_quiet',
        'rating_internet',
        'comment',
        'wants_contact',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wants_contact' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function feedbackToken()
    {
        return $this->belongsTo(FeedbackToken::class);
    }
}
