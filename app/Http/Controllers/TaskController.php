<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller {
    // 1. عرض المهام النشطة (مع اسم التصنيف وصاحب المهمة)
    public function index() {
        $tasks = Task::with(['category', 'user'])->get();
        return view('tasks.index', compact('tasks'));
    }

    // 2. واجهة إضافة مهمة جديدة
    public function create() {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    // 3. حفظ المهمة في القاعدة
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id'
        ]);

        // نضع user_id = 1 افتراضياً للتجربة
        Task::create($request->all() + ['user_id' => 1]); 
        return redirect()->route('tasks.index')->with('success', 'تمت إضافة المهمة بنجاح');
    }

    // 4. حذف المهمة (أرشفة - Soft Delete)
    public function destroy(Task $task) {
        $task->delete(); 
        return back()->with('success', 'تم نقل المهمة للأرشيف');
    }

    // 5. عرض الأرشيف (المحذوفات فقط)
    public function trashed() {
        $tasks = Task::onlyTrashed()->with('category')->get();
        return view('tasks.trashed', compact('tasks'));
    }

    // 6. استعادة من الأرشيف
    public function restore($id) {
        Task::withTrashed()->where('id', $id)->restore();
        return back()->with('success', 'تم استعادة المهمة بنجاح');
    }

    // 7. حذف نهائي
    public function forceDelete($id) {
        Task::withTrashed()->where('id', $id)->forceDelete();
        return back()->with('success', 'تم الحذف النهائي بنجاح');
    }
}