<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::when($request->filled('search'), function ($q) use ($request) {
            $s = $request->search;
            $q->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%")->orWhere('isbn', 'like', "%$s%");
        })->latest('id')->paginate(12)->withQueryString();

        $issues = BookIssue::with(['book', 'student'])->latest('id')->take(15)->get();
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        $availableBooks = Book::where('available_copies', '>', 0)->orderBy('title')->get();

        return view('modules.library.index', compact('books', 'issues', 'students', 'availableBooks'));
    }

    public function storeBook(Request $request)
    {
        $data = $request->validate([
            'isbn' => ['nullable', 'string', 'max:30', 'unique:books,isbn'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'total_copies' => ['required', 'integer', 'min:1'],
            'shelf_location' => ['nullable', 'string', 'max:40'],
        ]);
        $data['available_copies'] = $data['total_copies'];
        Book::create($data);
        return back()->with('success', 'Book added to library catalog.');
    }

    public function issueBook(Request $request)
    {
        $data = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'student_id' => ['required', 'exists:students,id'],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $book = Book::findOrFail($data['book_id']);
        if ($book->available_copies < 1) {
            return back()->with('error', 'No available copies of this book.');
        }

        DB::transaction(function () use ($data, $book) {
            BookIssue::create([
                'book_id' => $book->id,
                'student_id' => $data['student_id'],
                'issued_by' => auth()->id(),
                'issue_date' => now()->toDateString(),
                'due_date' => $data['due_date'],
                'status' => 'issued',
            ]);
            $book->decrement('available_copies');
        });

        return back()->with('success', 'Book issued to student.');
    }

    public function returnBook(BookIssue $bookIssue)
    {
        if ($bookIssue->status === 'returned') {
            return back()->with('error', 'Book already returned.');
        }
        DB::transaction(function () use ($bookIssue) {
            $daysLate = max(0, now()->startOfDay()->diffInDays($bookIssue->due_date, false) * -1);
            $fine = $daysLate > 0 ? $daysLate * 5 : 0;
            $bookIssue->update([
                'return_date' => now()->toDateString(),
                'fine_amount' => $fine,
                'status' => 'returned',
            ]);
            $bookIssue->book->increment('available_copies');
        });
        return back()->with('success', 'Book returned successfully.');
    }

    public function destroyBook(Book $book)
    {
        $book->delete();
        return back()->with('success', 'Book removed.');
    }
}
