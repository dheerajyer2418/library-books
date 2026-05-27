<?php

namespace App\Controllers;

use App\Models\BookModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Books extends BaseController
{
    private BookModel $books;

    public function __construct()
    {
        $this->books = new BookModel();
    }

    public function index(): string
    {
        return view('books/index', [
            'books' => $this->books->orderBy('title', 'ASC')->findAll(),
        ]);
    }

    public function new(): string
    {
        return view('books/form', [
            'book' => $this->emptyBook(),
            'errors' => session('errors') ?? [],
            'title' => 'Add Book',
            'action' => site_url('books'),
            'buttonLabel' => 'Save',
        ]);
    }

    public function create()
    {
        $data = $this->bookData();

        if (! $this->validateData($data, $this->rules(), $this->messages())) {
            return redirect()
                ->to(site_url('books/new'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if (! $this->books->insert($data)) {
            return redirect()
                ->to(site_url('books/new'))
                ->withInput()
                ->with('errors', $this->books->errors());
        }

        return redirect()
            ->to(site_url('books'))
            ->with('success', 'Book was successfully added.');
    }

    public function edit(int $id): string
    {
        $book = $this->findBook($id);

        return view('books/form', [
            'book' => $book,
            'errors' => session('errors') ?? [],
            'title' => 'Edit Book',
            'action' => site_url("books/{$id}"),
            'buttonLabel' => 'Update',
        ]);
    }

    public function update(int $id)
    {
        $this->findBook($id);
        $data = $this->bookData();

        if (! $this->validateData($data, $this->rules(), $this->messages())) {
            return redirect()
                ->to(site_url("books/{$id}/edit"))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        if (! $this->books->update($id, $data)) {
            return redirect()
                ->to(site_url("books/{$id}/edit"))
                ->withInput()
                ->with('errors', $this->books->errors());
        }

        return redirect()
            ->to(site_url('books'))
            ->with('success', 'Book was successfully updated.');
    }

    public function delete(int $id)
    {
        $this->findBook($id);
        $this->books->delete($id);

        return redirect()
            ->to(site_url('books'))
            ->with('success', 'Book was successfully deleted.');
    }

    private function bookData(): array
    {
        return [
            'title' => trim((string) $this->request->getPost('title')),
            'author' => trim((string) $this->request->getPost('author')),
            'genre' => trim((string) $this->request->getPost('genre')),
            'publication_year' => $this->request->getPost('publication_year'),
        ];
    }

    private function findBook(int $id): array
    {
        $book = $this->books->find($id);

        if (! $book) {
            throw PageNotFoundException::forPageNotFound("Book {$id} was not found.");
        }

        return $book;
    }

    private function emptyBook(): array
    {
        return [
            'title' => '',
            'author' => '',
            'genre' => '',
            'publication_year' => '',
        ];
    }

    private function rules(): array
    {
        return [
            'title' => 'required|min_length[1]|max_length[255]',
            'author' => 'required|min_length[1]|max_length[255]',
            'genre' => 'permit_empty|max_length[120]',
            'publication_year' => 'required|integer|greater_than_equal_to[1000]|less_than_equal_to[2100]',
        ];
    }

    private function messages(): array
    {
        return [
            'title' => [
                'required' => 'The book title is required.',
            ],
            'author' => [
                'required' => 'The author is required.',
            ],
            'publication_year' => [
                'required' => 'The publication year is required.',
                'integer' => 'The publication year must be a whole number.',
                'greater_than_equal_to' => 'The publication year must be 1000 or later.',
                'less_than_equal_to' => 'The publication year must be 2100 or earlier.',
            ],
        ];
    }
}
