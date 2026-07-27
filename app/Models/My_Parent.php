<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Translatable\HasTranslations;

class My_Parent extends Authenticatable
{
    use HasTranslations;
    public $translatable = ['Name_Father', 'Job_Father', 'Name_Mother', 'Job_Mother'];
    protected $table = 'my_parents';
    protected $guarded = [];
    public function nationalityFather()
    {
        return $this->belongsTo('App\Models\Nationalitie', 'Nationality_Father_id');
    }

    public function bloodTypeFather()
    {
        return $this->belongsTo('App\Models\Type_Blood', 'Blood_Type_Father_id');
    }

    public function religionFather()
    {
        return $this->belongsTo('App\Models\Religion', 'Religion_Father_id');
    }

    public function nationalityMother()
    {
        return $this->belongsTo('App\Models\Nationalitie', 'Nationality_Mother_id');
    }

    public function bloodTypeMother()
    {
        return $this->belongsTo('App\Models\Type_Blood', 'Blood_Type_Mother_id');
    }

    public function religionMother()
    {
        return $this->belongsTo('App\Models\Religion', 'Religion_Mother_id');
    }
}
