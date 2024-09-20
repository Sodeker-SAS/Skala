<?php 

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

use App\Notifications\UserResetPassword;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // 'name',
        // 'email',
        // 'password',
        // 'identificacion',
        // 'id_zona',
        // 'id_sucursal',
        // 'estado',
        // 'bpass',
        // 'correoFacturacion',
        // 'celular',
        // 'fechaVencimientoMembresia',
        // 'estadoVencido',
        // 'uuid',
        // 'telefono',
        // 'idDepartamento',
        // 'idMunicipio',
        // 'idSucursal',
        // 'imgUser',
        // 'imgLogoEmpresa'
        'name',
        'email',
        'email_verified_at',
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'remember_token',
        'created_at',
        'updated_at',
        'imgUser',
        'imgLogoEmpresa',
        'idDepartamento',
        'idMunicipio',
        'idSucursal',
        'identificacion',
        'bpass',
        'estado',
        'telefono'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function roles() {
        return $this
            ->belongsToMany('App\Models\Role')
            ->withTimestamps();
    }

    public function sendPasswordResetNotification($token) {
        $this->notify(new UserResetPassword($token));
    }

    public function authorizeRoles($roles) {
        if ($this->hasAnyRole($roles)) {
            return true;
        }
        abort(401, 'Esta acción no está autorizada.');
    }
    
    public function hasAnyRole($roles) {
        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ($this->hasRole($role)) {
                    return true;
                }
            }
        } else {
            if ($this->hasRole($roles)) {
                return true;
            }
        }
        return false;
    }
    
    public function hasRole($role) {
        if ($this->roles()->where('name', $role)->first()) {
            return true;
        }
        return false;
    }

}
