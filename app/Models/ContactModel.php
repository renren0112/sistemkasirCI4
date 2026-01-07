<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table = 'cms_contact';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'subject',
        'message',
        'created_at'
    ];

    protected $useTimestamps = false;
}
