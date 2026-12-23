<?php

namespace App\Models;

use CodeIgniter\Model;

class RecordModel extends Model
{
    public const STATES = [
        'Johor', 'Kedah', 'Kelantan', 'Kuala Lumpur', 'Labuan', 'Melaka',
        'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis', 'Pulau Pinang',
        'Putrajaya', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu',
    ];

    public const GENDERS = ['Male', 'Female'];

    protected $table         = 'records';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'phone', 'email', 'state', 'gender'];

    /** Search by name, filter by gender and sort by name */
    public function search(string $name, string $gender, string $sort): array
    {
        if ($name !== '') {
            $this->like('name', $name);
        }

        if (in_array($gender, self::GENDERS, true)) {
            $this->where('gender', $gender);
        }

        if ($sort === 'asc' || $sort === 'desc') {
            $this->orderBy('name', $sort);
        } else {
            $this->orderBy('id', 'DESC');
        }

        return $this->findAll();
    }
}
