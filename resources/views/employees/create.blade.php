<x-layouts.app>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="mb-2 text-sm text-slate-500">
                <a href="{{ route('employees.index') }}" class="hover:text-primary transition">الموظفين</a> / 
                <span class="text-slate-800 font-bold">إضافة موظف جديد</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">إضافة موظف جديد</h2>
        </div>
        <a href="{{ route('employees.index') }}" class="bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl font-semibold border border-slate-200 shadow-sm transition-colors text-sm">
            رجوع
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-r-4 border-red-500 rounded-lg">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-red-500 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <h3 class="text-red-800 font-bold">يوجد أخطاء في البيانات المدخلة:</h3>
                    </div>
                    <ul class="list-disc list-inside text-red-700 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">صورة الموظف <span class="text-red-500">*</span></label>
                <input type="file" name="avatar" accept="image/*" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer focus:outline-none">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Basic Info -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الاسم الكامل (عربي) <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name_ar" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الاسم الكامل (إنجليزي) <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الموظف (فريد) <span class="text-red-500">*</span></label>
                    <input type="text" name="employee_code" minlength="6" required placeholder="مثال: EMP001" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">كلمة المرور (6 أحرف فأكثر) <span class="text-red-500">*</span></label>
                    <input type="password" name="password" minlength="6" required placeholder="كلمة مرور التطبيق" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الهاتف <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الهوية الوطنية</label>
                    <input type="text" name="national_id" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                
                <!-- Job details -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">تاريخ التعيين <span class="text-red-500">*</span></label>
                    <input type="date" name="hire_date" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الراتب الأساسي <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="base_salary" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">القسم</label>
                    <select name="department_id" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="">اختر القسم</option>
                        @foreach(\App\Models\Department::all() as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">نوع التوظيف</label>
                    <select name="employment_type" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="full_time">دوام كامل</option>
                        <option value="part_time">دوام جزئي</option>
                        <option value="contract">عقد</option>
                    </select>
                </div>
                
                <!-- Role -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">تفعيل الحساب؟</label>
                    <select name="is_active" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="1">نشط</option>
                        <option value="0">غير نشط</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 border-t border-slate-100 pt-6">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-xl font-medium shadow-sm transition-colors text-sm">
                    حفظ بيانات الموظف
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
