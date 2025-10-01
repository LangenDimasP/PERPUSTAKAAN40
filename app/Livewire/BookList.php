<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class BookList extends Component
{
    use WithPagination;
    
    public $sort = 'newest';
    public $category = '';

    protected $queryString = ['sort', 'category'];

    protected $listeners = ['bookAdded' => '$refresh'];

    public function mount()
    {
        $this->sort = request('sort', 'newest');
        $this->category = request('category', '');
    }

    public function updateSort($value)
    {
        $this->sort = $value;
        $this->resetPage();
    }

    // Add this method to handle filter removal
    public function removeFilter($type)
    {
        if ($type === 'category') {
            $this->category = '';
        } elseif ($type === 'sort') {
            $this->sort = 'newest';
        }
        $this->resetPage();
    }

    // Add this method to handle removing all filters
    public function removeAllFilters()
    {
        $this->category = '';
        $this->sort = 'newest';
        $this->resetPage();
    }

   public function render()
{
    $books = Book::query()
        ->when($this->category, function($query) {
            return $query->where('category', $this->category);
        })
        ->when($this->sort === 'rating', function($query) {
            return $query->withAvg('reviews', 'rating')
                        ->orderByDesc('reviews_avg_rating')
                        ->orderByDesc('created_at');
        }, function($query) {
            return $query->latest();
        })
        ->withAvg('reviews', 'rating')
        ->paginate(12);

    return view('livewire.book-list', [
        'books' => $books,
        'categories' => Category::pluck('name')
    ]);
}
}