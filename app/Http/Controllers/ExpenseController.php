<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use App\Http\Resources\ExpenseResource;

class ExpenseController extends Controller
{

    // دالة استعراض كل مصاريف المستخدم الحالي
    public function index()
    {
        // نجلب المصاريف الخاصة بصاحب التوكن فقط (ترتيب تنازلي حسب الأحدث)
        $expenses = Expense::where('user_id', auth()->id())
            ->orderBy('entry_date', 'desc')
            ->get();

        return response([
            'expenses' => ExpenseResource::collection($expenses)
        ], 200);
    }
    // دالة جلب ملخص المصاريف
    public function summary()
    {
        // 1. حساب إجمالي المبالغ
        $totalAmount = Expense::where('user_id', auth()->id())->sum('amount');

        // 2. حساب عدد العمليات
        $expensesCount = Expense::where('user_id', auth()->id())->count();

        return response([
            'message' => 'ملخص حسابك',
            'total_amount' => $totalAmount,
            'expenses_count' => $expensesCount
        ], 200);
    }
    // دالة إضافة مصروف جديد
    public function store(Request $request)
    {
        $fields = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'entry_date' => 'required|date',
            // شروط الصورة: يجب أن تكون ملف صورة، حجمها لا يتعدى 2 ميجا (2048 كيلوبايت)
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePath = null;

        // إذا قام المستخدم برفع صورة
        if ($request->hasFile('image')) {
            // احفظها في مجلد اسمه receipts داخل الـ public storage
            $imagePath = $request->file('image')->store('receipts', 'public');
        }

        $expense = Expense::create([
            'user_id' => auth()->id(),
            'title' => $fields['title'],
            'amount' => $fields['amount'],
            'category' => $fields['category'],
            'entry_date' => $fields['entry_date'],
            'image' => $imagePath, // مسار الصورة في قاعدة البيانات
        ]);

        return response([
            'message' => 'تم إضافة المصروف مع الفاتورة بنجاح!',
            'expense' => $expense
        ], 201);
    }    // دالة حذف مصروف معين
    public function destroy($id)
    {
        // 1. نبحث عن المصروف بالرقم (ID)
        $expense = Expense::find($id);

        // 2. هل المصروف موجود أصلاً؟
        if (!$expense) {
            return response(['message' => 'المصروف غير موجود'], 404);
        }

        // 3. الأمان: هل هذا المصروف يخص المستخدم الحالي؟
        if ($expense->user_id !== auth()->id()) {
            return response(['message' => 'غير مصرح لك بحذف هذا المصروف'], 403);
        }

        // 4. إذا كل شيء سليم، نحذفه!
        $expense->delete();

        return response(['message' => 'تم حذف المصروف بنجاح'], 200);
    }

    // دالة تعديل مصروف موجود
    public function update(Request $request, $id)
    {
        // 1. نبحث عن المصروف
        $expense = Expense::find($id);

        // 2. التحقق من وجوده
        if (!$expense) {
            return response(['message' => 'المصروف غير موجود'], 404);
        }

        // 3. الأمان: هل هذا المصروف يخص المستخدم؟
        if ($expense->user_id !== auth()->id()) {
            return response(['message' => 'غير مصرح لك بتعديل هذا المصروف'], 403);
        }

        // 4. التحقق من البيانات المرسلة (ميزة احترافية: sometimes)
        // كلمة sometimes تعني: "إذا أرسل المستخدم هذا الحقل، تأكد من صحته، وإذا لم يرسله، تجاهله"
        $fields = $request->validate([
            'title' => 'sometimes|required|string',
            'amount' => 'sometimes|required|numeric',
            'category' => 'sometimes|required|string',
            'entry_date' => 'sometimes|required|date',
        ]);

        // 5. تحديث البيانات في قاعدة البيانات
        $expense->update($fields);

        return response([
            'message' => 'تم تعديل المصروف بنجاح',
            'expense' => $expense // نرجع المصروف بشكله الجديد
        ], 200);
    }

}