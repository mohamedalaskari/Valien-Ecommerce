<?php

namespace App\Http\Controllers\Admin\Dashboard\User;

use App\DataTables\Admin\User\UserDataTable;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.user.index');
    }

    public function create()
    {
        return view('admin.dashboard.user.create');
    }

    public function show(User $user)
    {
        return view('admin.dashboard.user.show', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'phone'    => 'nullable|string|max:50',
            'password' => 'required|string|min:8|confirmed',
            'gender'   => 'nullable|in:male,female',
            'birthday' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'password'  => $request->password,
            'gender'    => $request->gender,
            'birthday'  => $request->birthday,
            'role'      => 'user',
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.dashboard.user.edit', compact('user'));
    }

    public function update(Request $request)
    {
       $user = User::where('email' , $request->email)->first();
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:50',
            'password' => 'nullable|string|min:8|confirmed',
            'gender'   => 'nullable|in:male,female',
            'birthday' => 'nullable|date|before:today',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'الاسم مطلوب',
            'name.max' => 'الاسم يجب ألا يتجاوز 255 حرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صحيح',
            'email.unique' => 'البريد الإلكتروني مستخدم من قبل',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 50 رقم',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            'gender.in' => 'النوع يجب أن يكون ذكر أو أنثى',
            'birthday.date' => 'تاريخ الميلاد غير صحيح',
            'birthday.before' => 'تاريخ الميلاد يجب أن يكون قبل اليوم',
        ]);

        try {
            $data = [
                'name'      => $validated['name'],
                'email'     => $validated['email'],
                'phone'     => $validated['phone'] ?? null,
                'gender'    => $validated['gender'] ?? null,
                'birthday'  => $validated['birthday'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ];

            if ($request->filled('password')) {
                $data['password'] = bcrypt($validated['password']);
            }

            $user->update($data);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'تم تحديث بيانات المستخدم بنجاح');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث البيانات: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    }
    public function showUser($id){
        $user = User::findOrFail($id);
        return view('admin.dashboard.user.show', compact('user'));
    }
}
