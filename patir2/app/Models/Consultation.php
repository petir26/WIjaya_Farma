<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = ['user_id', 'doctor_name', 'complaint', 'status'];
    public function user() { return $this->belongsTo(User::class); }
    public function messages() { return $this->hasMany(ConsultationMessage::class); }
    public function doctorReview() { return $this->hasOne(DoctorReview::class); }
}
