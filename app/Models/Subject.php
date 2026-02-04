<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'tbl_subject';
    protected $primaryKey = 'SubID';

    protected $fillable = [
        'SubName',
        'SubDesc',
        'Credit'
    ];

    public function studies()
    {
        return $this->hasMany(Study::class, 'SubID', 'SubID');
    }
}
