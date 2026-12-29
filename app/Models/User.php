<?php

namespace App\Models;

// ... autres uses
use App\Models\Concerns\HasAccessControl;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // existing code...
	use SoftDeletes, HasAccessControl;

    const DELETED_AT = 'deleted_on';   // colonne déjà présente dans votre table users

	
}
