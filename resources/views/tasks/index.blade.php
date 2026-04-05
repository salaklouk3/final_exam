@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>قائمة المهام النشطة</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ إضافة مهمة</a>
</div>

<table class="table table-hover shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>المهمة</th>
            <th>التصنيف</th>
            <th>صاحب المهمة</th>
            <th>الحالة</th>
            <th>العمليات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>
                <span class="badge shadow-sm" style="background-color: {{ $task->category->color }}">
                    {{ $task->category->name }}
                </span>
            </td>
            <td>{{ $task->user->name }}</td>
            <td>
                @if($task->status == 'completed')
                    <span class="badge bg-success">مكتملة</span>
                @else
                    <span class="badge bg-warning text-dark">قيد الانتظار</span>
                @endif
            </td>
            <td>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">نقل للأرشيف</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection