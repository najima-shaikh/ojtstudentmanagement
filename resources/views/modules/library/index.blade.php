@extends('layouts.app')
@section('title', 'Library Management')
@section('breadcrumb', 'Operations / Library')

@section('content')
<x-page-header title="Library Management" subtitle="Manage book catalog, issue/return tracking, and late return fines." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="sms-card p-5 space-y-6">
        <div>
            <h2 class="text-sm font-semibold mb-3">Add Book</h2>
            <form action="{{ route('library.books.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <input type="text" name="title" placeholder="Book Title *" required class="sms-input">
                <input type="text" name="author" placeholder="Author *" required class="sms-input">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="isbn" placeholder="ISBN" class="sms-input">
                    <input type="text" name="category" placeholder="Category *" required class="sms-input">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="total_copies" value="5" min="1" required class="sms-input">
                    <input type="text" name="shelf_location" placeholder="Shelf (A-1)" class="sms-input">
                </div>
                <button class="sms-btn-primary w-full">Add Book</button>
            </form>
        </div>

        <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-sm font-semibold mb-3">Issue Book</h2>
            <form action="{{ route('library.issue') }}" method="POST" class="space-y-2.5">
                @csrf
                <select name="book_id" class="sms-input">@foreach($availableBooks as $b)<option value="{{ $b->id }}">{{ $b->title }} ({{ $b->available_copies }} avail)</option>@endforeach</select>
                <select name="student_id" class="sms-input">@foreach($students as $s)<option value="{{ $s->id }}">{{ $s->full_name }}</option>@endforeach</select>
                <div><label class="sms-label">Due Date</label><input type="date" name="due_date" value="{{ now()->addDays(14)->toDateString() }}" required class="sms-input"></div>
                <button class="sms-btn-secondary w-full">Issue Book</button>
            </form>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-2">
        <div class="sms-card p-5">
            <form method="GET" class="flex gap-2 mb-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, author, ISBN..." class="sms-input max-w-xs">
                <button class="sms-btn-secondary">Search</button>
            </form>
            <table class="w-full text-left text-xs">
                <thead><tr><th class="sms-table-th">Title</th><th class="sms-table-th">Author</th><th class="sms-table-th">Category</th><th class="sms-table-th">Copies</th></tr></thead>
                <tbody>
                    @foreach($books as $b)
                    <tr>
                        <td class="sms-table-td font-semibold">{{ $b->title }} <span class="text-slate-400 font-mono">{{ $b->isbn }}</span></td>
                        <td class="sms-table-td">{{ $b->author }}</td>
                        <td class="sms-table-td">{{ $b->category }}</td>
                        <td class="sms-table-td">{{ $b->available_copies }} / {{ $b->total_copies }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $books->links() }}</div>
        </div>

        <div class="sms-card p-5">
            <h2 class="text-sm font-semibold mb-3">Issued Books & Returns</h2>
            <table class="w-full text-left text-xs">
                <thead><tr><th class="sms-table-th">Book</th><th class="sms-table-th">Student</th><th class="sms-table-th">Due Date</th><th class="sms-table-th">Status</th><th class="sms-table-th text-right">Action</th></tr></thead>
                <tbody>
                    @foreach($issues as $iss)
                    <tr>
                        <td class="sms-table-td font-medium">{{ $iss->book->title ?? '' }}</td>
                        <td class="sms-table-td">{{ $iss->student->full_name ?? '' }}</td>
                        <td class="sms-table-td">{{ $iss->due_date->format('d M Y') }}</td>
                        <td class="sms-table-td"><x-badge :type="$iss->status === 'returned' ? 'success' : 'warning'">{{ ucfirst($iss->status) }}</x-badge></td>
                        <td class="sms-table-td text-right">
                            @if($iss->status !== 'returned')
                                <form action="{{ route('library.return', $iss) }}" method="POST">@csrf<button class="text-brand-600 hover:underline">Mark Returned</button></form>
                            @else
                                Fine: ₹{{ $iss->fine_amount }}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
