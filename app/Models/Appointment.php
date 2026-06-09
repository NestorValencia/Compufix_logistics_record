<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Campos permitidos para guardar masivamente
    protected $fillable = [
        'user_id',
        'technician_id',
        'type',
        'status',
        'equipment_type',
        'equipment_count',
        'scheduled_date',
    ];

    // Relación: Una cita pertenece a un cliente
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Una cita puede tener asignado un técnico de Compufix
    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}