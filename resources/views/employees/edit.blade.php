<x-layouts.app>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="mb-2 text-sm text-slate-500">
                <a href="{{ route('employees.index') }}" class="hover:text-primary transition">الموظفين</a> / 
                <span class="text-slate-800 font-bold">تعديل بيانات الموظف</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 mt-2">تعديل الموظف: {{ $employee->full_name_ar ?? $employee->full_name }}</h2>
        </div>
        <a href="{{ route('employees.index') }}" class="bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl font-semibold border border-slate-200 shadow-sm transition-colors text-sm">
            رجوع
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
        <form action="{{ route('employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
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
            
            <div class="mb-6 flex items-center gap-4">
                @if($employee->avatar_url)
                    <img src="{{ $employee->avatar_url }}" alt="الصورة الشخصية" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200">
                @else
                    <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center shrink-0 border border-slate-200 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                    </div>
                @endif
                <div class="flex-1">
                    <label class="block text-sm font-bold text-slate-700 mb-2">تحديث الصورة الشخصية (اختياري)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer focus:outline-none">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Basic Info -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الاسم الكامل (عربي) <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name_ar" value="{{ $employee->full_name_ar }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الاسم الكامل (إنجليزي) <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ $employee->full_name }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الموظف (فريد) <span class="text-red-500">*</span></label>
                    <input type="text" name="employee_code" value="{{ $employee->employee_code }}" minlength="6" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">كلمة المرور <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" name="password" value="{{ $employee->password }}" minlength="6" placeholder="كلمة المرور" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20" dir="ltr">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[10px] text-slate-400">عدّل للتغيير</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ $employee->email }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الهاتف <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ $employee->phone }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20 text-left" dir="ltr">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">رقم الهوية الوطنية</label>
                    <input type="text" name="national_id" value="{{ $employee->national_id }}" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                
                <!-- Job details -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">تاريخ التعيين <span class="text-red-500">*</span></label>
                    <input type="date" name="hire_date" value="{{ $employee->hire_date ? \Carbon\Carbon::parse($employee->hire_date)->format('Y-m-d') : '' }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">الراتب الأساسي <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="base_salary" value="{{ $employee->base_salary }}" required class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">القسم</label>
                    <select name="department_id" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="">اختر القسم</option>
                        @foreach(\App\Models\Department::all() as $dept)
                            <option value="{{ $dept->id }}" {{ $employee->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">نوع التوظيف</label>
                    <select name="employment_type" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="full_time" {{ $employee->employment_type == 'full_time' ? 'selected' : '' }}>دوام كامل</option>
                        <option value="part_time" {{ $employee->employment_type == 'part_time' ? 'selected' : '' }}>دوام جزئي</option>
                        <option value="contract" {{ $employee->employment_type == 'contract' ? 'selected' : '' }}>عقد</option>
                    </select>
                </div>
                
                <!-- Role -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">تفعيل الحساب؟</label>
                    <select name="is_active" class="w-full border border-slate-200 rounded-xl px-4 py-2 focus:border-primary focus:ring-primary/20">
                        <option value="1" {{ $employee->is_active ? 'selected' : '' }}>نشط</option>
                        <option value="0" {{ !$employee->is_active ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 border-t border-slate-100 pt-6">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-xl font-medium shadow-sm transition-colors text-sm">
                    حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
