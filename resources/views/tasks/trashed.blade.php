@extends('layouts.app')

@section('content')
<h2>أرشيف المهام المحذوفة</h2>
<table class="table mt-4 shadow-sm">
    <thead class="table-secondary">
        <tr>
            <th>المهمة</th>
            <th>العمليات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>
                <a href="{{ route('tasks.restore', $task->id) }}" class="btn btn-sm btn-warning">استعادة</a>
                <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">حذف نهائي</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection