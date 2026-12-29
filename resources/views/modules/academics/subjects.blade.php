@extends('layouts.app')
@section('title', 'Subjects')
@section('breadcrumb', 'Academics / Subjects')

@section('content')
<x-page-header title="Subject Management" subtitle="Manage curriculum subjects, codes, and categories." />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="sms-card p-5">
        <h2 class="text-sm font-semibold mb-4">Add New Subject</h2>
        <form action="{{ route('academics.subjects.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="sms-label">Subject Name</label><input type="text" name="name" required class="sms-input" placeholder="Mathematics"></div>
            <div><label class="sms-label">Subject Code</label><input type="text" name="code" required class="sms-input" placeholder="MATH-101"></div>
            <div>
                <label class="sms-label">Category</label>
                <select name="category" class="sms-input">
                    <option value="core">Core</option>
                    <option value="language">Language</option>
                    <option value="science">Science</option>
                    <option value="math">Mathematics</option>
                    <option value="social">Social Studies</option>
                    <option value="elective">Elective / IT</option>
                    <option value="practical">Practical / Lab</option>
                </select>
            </div>
            <div><label class="sms-label">Description</label><textarea name="description" rows="2" class="sms-input"></textarea></div>
            <button class="sms-btn-primary w-full">Save Subject</button>
        </form>
    </div>

    <div class="sms-card p-5 lg:col-span-2">
        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search subject name or code..." class="sms-input max-w-xs">
            <button class="sms-btn-secondary">Search</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="sms-table-th">Code</th>
                        <th class="sms-table-th">Name</th>
                        <th class="sms-table-th">Category</th>
                        <th class="sms-table-th">Classes</th>
                        <th class="sms-table-th text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $sub)
                    <tr>
                        <td class="sms-table-td font-mono text-xs">{{ $sub->code }}</td>
                        <td class="sms-table-td font-medium">{{ $sub->name }}</td>
                        <td class="sms-table-td"><x-badge type="info">{{ ucfirst($sub->category) }}</x-badge></td>
                        <td class="sms-table-td">{{ $sub->classes_count }}</td>
                        <td class="sms-table-td text-right">
                            <form id="del-sub-{{ $sub->id }}" action="{{ route('academics.subjects.destroy', $sub) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del-sub-{{ $sub->id }}')" class="text-xs text-rose-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $subjects->links() }}</div>
    </div>
</div>
@endsection
