<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم المهام</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { height: 100vh; width: 250px; background: #343a40; color: white; position: fixed; top: 0; right: 0; padding: 20px; }
        .main-content { margin-right: 250px; padding: 40px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 10px; margin-bottom: 10px; border-radius: 5px; }
        .sidebar a:hover { background: #495057; color: white; }
    </style>
</head>
<body>
    <!-- الداش بورد (القائمة الجانبية) -->
    <div class="sidebar shadow">
        <h4 class="text-center text-primary mb-4">نظام المهام</h4>
        <a href="{{ route('tasks.index') }}">🏠 قائمة المهام</a>
        <a href="{{ route('tasks.create') }}">➕ إضافة مهمة</a>
        <a href="{{ route('tasks.trashed') }}">🗑️ الأرشيف</a>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <div class="card shadow-sm p-4 bg-white rounded">
            @yield('content')
        </div>
    </div>
</body>
</html>