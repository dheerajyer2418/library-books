<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'author', 'genre', 'publication_year'];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    protected $validationRules = [
        'title' => 'required|min_length[1]|max_length[255]',
        'author' => 'required|min_length[1]|max_length[255]',
        'genre' => 'permit_empty|max_length[120]',
        'publication_year' => 'required|integer|greater_than_equal_to[1000]|less_than_equal_to[2100]',
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'The book title is required.',
        ],
        'author' => [
            'required' => 'The author is required.',
        ],
        'publication_year' => [
            'required' => 'The publication year is required.',
            'integer' => 'The publication year must be a whole number.',
        ],
    ];
}
