<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- AGREGAR ESTA LÍNEA

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasApiTokens, Notifiable; // <--- AGREGAR HasApiTokens AQUÍ

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
   protected $fillable = [
       'name',
       'surname',
       'email',
       'password',
       'telefono',
       'google_id',
       'nacionalidad',
       'rol',
       'imagen',
   ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
   public function cursos()
   {
       return $this->belongsToMany(
           \App\Models\Curso::class,
           'curso_alumno',    // <--- minúscula, igual que en el modelo y la base
           'idAlumno',
           'idCurso'
       );
   }
public function rolNombre()
{
    return $this->belongsTo(\App\Models\Rol::class, 'rol');
}

public function nacionalidad()
    {
        return $this->belongsTo(\App\Models\Nacionalidad::class, 'nacionalidad');
    }

}
