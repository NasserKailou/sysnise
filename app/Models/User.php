<?php

namespace App\Models;

// ... autres uses
use App\Models\Concerns\HasAccessControl;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    use \App\Models\Concerns\SuppressionLogique;

    // existing code...
	use HasAccessControl;


	
}
