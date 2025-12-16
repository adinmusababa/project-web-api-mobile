<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Santri extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['nis', 'nama', 'kelas', 'alamat'];

    // Define the username field for authentication (e.g., nis)
    public function getAuthIdentifierName()
    {
        return 'nis';
    }
}
