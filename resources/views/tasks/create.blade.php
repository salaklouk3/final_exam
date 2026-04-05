@extends('layouts.app')

@section('content')
<h2>إضافة مهمة جديدة</h2>
<form action="{{ route('tasks.store') }}" method="POST" class="mt-4 shadow p-4 bg-white rounded">
    @csrf
    <div class="mb-3">
        <label class="form-label">عنوان المهمة</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">الوصف</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">التصنيف</label>
        <select name="category_id" class="form-select" required>
            <option value="">اختر التصنيف...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success w-100">حفظ المهمة</button>
</form>
@endsection