<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nik',
        'username',
        'username_mobile',
        'name',
        'email',
        'password',
        'role',
        'jenis',
        'id_role',
        'is_penilai',
        'kpi_indikator_individu',
        'kpi_bobot_individu',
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
        'is_penilai' => 'boolean',
        'kpi_indikator_individu' => 'array',
        'kpi_bobot_individu' => 'array',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function overtimes()
    {
        return $this->hasMany(Overtime::class);
    }

    public function referensiWfo()
    {
        return $this->hasOne(ReferensiWfo::class, 'custid');
    }

    public function kpiRole()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function isPenilai(): bool
    {
        return (bool) $this->is_penilai && !empty($this->id_role);
    }

    /**
     * Parse tanggal lahir dari NIK (digit 7–12, DDMMYY; hari +40 = perempuan).
     */
    public static function birthDateFromNik(?string $nik): ?\Carbon\Carbon
    {
        $nik = preg_replace('/\D/', '', (string) $nik);
        if (strlen($nik) < 12) {
            return null;
        }

        $day = (int) substr($nik, 6, 2);
        $month = (int) substr($nik, 8, 2);
        $yearShort = (int) substr($nik, 10, 2);

        if ($day > 40) {
            $day -= 40;
        }

        if ($day < 1 || $day > 31 || $month < 1 || $month > 12) {
            return null;
        }

        $currentShort = (int) now('Asia/Jakarta')->format('y');
        $year = $yearShort > $currentShort ? 1900 + $yearShort : 2000 + $yearShort;

        if (!checkdate($month, $day, $year)) {
            return null;
        }

        return \Carbon\Carbon::create($year, $month, $day, 0, 0, 0, 'Asia/Jakarta')->startOfDay();
    }

    public function getBirthDateFromNikAttribute(): ?\Carbon\Carbon
    {
        return static::birthDateFromNik($this->nik);
    }

    public function getBirthDateFromNikLabelAttribute(): string
    {
        $date = $this->birth_date_from_nik;
        if (!$date) {
            return '-';
        }

        $label = $date->locale('id')->isoFormat('D MMMM YYYY');
        $age = $date->age;

        return $label . ' (' . $age . ' tahun)';
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
