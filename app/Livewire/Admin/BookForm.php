<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

class BookForm extends Component
{
    use WithFileUploads;

    public $title;
    public $author;
    public $publisher;
    public $isbn;
    public $publication_year;
    public $synopsis;
    public $cover_image;
    public $total_copies;
    public $available_copies;
    public $category;

    protected $rules = [
        'title' => 'required|min:3',
        'author' => 'required|min:3',
        'publisher' => 'required',
        'isbn' => 'required|unique:books,isbn',
        'publication_year' => 'required|numeric|min:1900|max:2024',
        'synopsis' => 'nullable|min:10',
        'cover_image' => 'required|image|max:2048',
        'total_copies' => 'required|numeric|min:1',
        'available_copies' => 'required|numeric|min:0',
        'category' => 'required'
    ];

    protected $messages = [
        'title.required' => 'Judul buku wajib diisi',
        'title.min' => 'Judul buku minimal 3 karakter',
        'author.required' => 'Nama penulis wajib diisi',
        'author.min' => 'Nama penulis minimal 3 karakter',
        'publisher.required' => 'Nama penerbit wajib diisi',
        'isbn.required' => 'ISBN wajib diisi',
        'isbn.unique' => 'ISBN sudah terdaftar',
        'publication_year.required' => 'Tahun terbit wajib diisi',
        'publication_year.numeric' => 'Tahun terbit harus berupa angka',
        'publication_year.min' => 'Tahun terbit minimal 1900',
        'publication_year.max' => 'Tahun terbit maksimal tahun sekarang',
        'synopsis.min' => 'Sinopsis minimal 10 karakter',
        'cover_image.required' => 'Cover buku wajib diupload',
        'cover_image.image' => 'File harus berupa gambar',
        'cover_image.max' => 'Ukuran file maksimal 2MB',
        'total_copies.required' => 'Total buku wajib diisi',
        'total_copies.numeric' => 'Total buku harus berupa angka',
        'total_copies.min' => 'Total buku minimal 1',
        'available_copies.required' => 'Jumlah buku tersedia wajib diisi',
        'available_copies.numeric' => 'Jumlah buku tersedia harus berupa angka',
        'available_copies.min' => 'Jumlah buku tersedia minimal 0',
        'category.required' => 'Kategori wajib dipilih'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $validated = $this->validate();

        $path = $this->cover_image->store('books', 'public');
        
        $book = Book::create([
            'title' => $this->title,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'isbn' => $this->isbn,
            'publication_year' => $this->publication_year,
            'synopsis' => $this->synopsis,
            'cover_image' => $path,
            'total_copies' => $this->total_copies,
            'available_copies' => $this->available_copies,
            'category' => $this->category,
            'average_rating' => 0 // Default rating for new books
        ]);

        // Emit event with book data for real-time update
        $this->dispatch('bookAdded', book: $book->toArray())->to('book-list');

        session()->flash('message', 'Buku berhasil ditambahkan.');
        
        // Reset form
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.book-form', [
            'categories' => Category::pluck('name')
        ]);
    }

    // Reset validation on mount
    public function mount()
    {
        $this->resetValidation();
    }

    // Helper method to reset form
    public function resetForm()
    {
        $this->reset();
        $this->resetValidation();
    }
}