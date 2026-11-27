<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * ConsultationRequest Model
 *
 * Represents an admissions/study consultation request submitted by
 * a prospective student via the contact form. Stores personal info,
 * the topic of inquiry, and admin follow-up notes with status tracking.
 */
class ConsultationRequest extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'topic',
        'message',
        'status',
        'admin_note',
        'ip_address',
    ];
}
