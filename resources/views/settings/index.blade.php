<x-layouts.app>
    
    <!-- Page Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="text-center md:text-right w-full">
            <h2 class="text-2xl font-bold text-slate-800">إعدادات النظام</h2>
            <p class="text-slate-500 mt-1">تخصيص القواعد، الصلاحيات، وهوية الشركة</p>
        </div>
        <div class="flex items-center gap-3 self-start md:self-auto flex-shrink-0">
            <button class="bg-white hover:bg-slate-50 text-slate-700 px-5 py-2.5 rounded-xl font-semibold border border-slate-200 shadow-sm transition-colors text-sm">
                إلغاء
            </button>
            <button type="submit" form="settings-form" class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-xl font-medium flex items-center gap-2 transition-colors shadow-sm text-sm">
                حفظ التغييرات
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" /></svg>
            </button>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">

        <!-- Right Column: Main Settings Forms -->
        <div class="flex-1 w-full space-y-6 order-2 lg:order-1">
            
            @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl border border-emerald-100 font-bold mb-4">
                {{ session('success') }}
            </div>
            @endif

            <form id="settings-form" action="{{ route('settings.update') }}" method="POST">
                @csrf
            <!-- Company Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-primary-light flex items-center justify-center text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg">معلومات الشركة</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-2">اسم المنشأة بالعربية</label>
                        <input type="text" name="company_name_ar" value="{{ $settings['company_name_ar'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-2">اسم المنشأة بالإنجليزية</label>
                        <input type="text" name="company_name_en" value="{{ $settings['company_name_en'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition" dir="ltr">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-2">الرقم الضريبي (VAT)</label>
                        <input type="text" name="vat_number" value="{{ $settings['vat_number'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition" dir="ltr">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 mb-2">الموقع الإلكتروني</label>
                        <input type="text" name="website" value="{{ $settings['website'] ?? '' }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition" dir="ltr">
                    </div>
                </div>
            </div>

            <!-- Roles and Permissions -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                        </div>
                        <h3 class="font-bold text-slate-800 text-lg">المستخدمون والأدوار</h3>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right text-slate-500">
                        <thead class="text-xs text-slate-400 border-b border-slate-100">
                            <tr>
                                <th scope="col" class="py-3 font-bold">اسم الحساب</th>
                                <th scope="col" class="py-3 font-bold text-center">البريد الإلكتروني</th>
                                <th scope="col" class="py-3 font-bold text-center">صلاحية الدور</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($users as $user)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 font-bold text-slate-800 text-sm">{{ $user->name }}</td>
                                <td class="py-4 text-center">{{ $user->email }}</td>
                                <td class="py-4 text-center">
                                    <form action="{{ route('settings.role.update', $user) }}" method="POST" class="flex items-center justify-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="role" class="bg-slate-50 border border-slate-200 rounded-lg px-2 py-1 text-xs outline-none">
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>مدير نظام (Admin)</option>
                                            <option value="employee" {{ $user->role === 'employee' ? 'selected' : '' }}>موظف (Employee)</option>
                                        </select>
                                        <button type="submit" class="text-primary hover:text-primary-dark">حفظ</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Working Hours and Rules -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 text-lg">ساعات العمل والقواعد</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Right: Official Hours -->
                    <div>
                        <h4 class="font-bold text-sm text-slate-800 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                            مواعيد الدوام الرسمي
                        </h4>
                        
                        <div class="flex gap-4 mb-4">
                            <div class="flex-1">
                                <label class="block text-[10px] text-slate-400 mb-1">بداية الدوام</label>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 flex items-center gap-2 justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <input type="time" name="start_time" form="settings-form" value="{{ $settings['start_time'] ?? '08:00' }}" class="text-sm font-bold text-slate-700 bg-transparent border-none outline-none w-full text-center" dir="ltr">
                                </div>
                            </div>
                            <div class="flex-1">
                                <label class="block text-[10px] text-slate-400 mb-1">نهاية الدوام</label>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 flex items-center gap-2 justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-slate-400"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <input type="time" name="end_time" form="settings-form" value="{{ $settings['end_time'] ?? '17:00' }}" class="text-sm font-bold text-slate-700 bg-transparent border-none outline-none w-full text-center" dir="ltr">
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 flex items-center justify-between mt-4">
                            <span class="text-xs font-semibold text-slate-500">ساعة استراحة</span>
                            <div class="flex items-center gap-2">
                                <input type="number" name="break_duration" form="settings-form" value="{{ $settings['break_duration'] ?? '60' }}" class="w-16 bg-white border border-slate-200 rounded-lg text-center text-sm font-bold text-slate-800 p-1 outline-none focus:ring-2 focus:ring-primary">
                                <span class="text-sm font-bold text-slate-800">دقيقة</span>
                            </div>
                        </div>

                        <h4 class="font-bold text-sm text-slate-800 mt-6 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>
                            الخصومات الآلية
                        </h4>

                        <div class="bg-gradient-to-br from-red-50 to-orange-50 border border-red-100 rounded-xl px-5 py-4 flex flex-col gap-5 mt-2">
                            <!-- Absence -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-bold text-red-800">نسبة الخصم لكل يوم غياب</span>
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.1" name="absence_deduction" form="settings-form" value="{{ $settings['absence_deduction'] ?? '3.3' }}" class="w-20 bg-white border border-red-200 rounded-lg text-center text-sm font-bold text-slate-800 p-1.5 outline-none focus:ring-2 focus:ring-red-400">
                                        <span class="text-xs font-bold text-red-600">%</span>
                                    </div>
                                </div>
                                <p class="text-[10px] text-red-400">تحسب كنسبة من <strong>الراتب الشهري</strong> (مثال: خصم راتب يوم كامل = 3.3%).</p>
                            </div>

                            <div class="h-px w-full bg-red-100"></div>

                            <!-- Lateness -->
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-bold text-red-800">حساب خصم التأخير</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[10px] text-red-500 font-bold bg-white px-2 py-1 rounded border border-red-200">تلقائي (تجميع ساعات)</span>
                                    </div>
                                </div>
                                <p class="text-[10px] text-red-400 leading-relaxed">يتم تجميع ساعات التأخير بدقة. عندما يصبح مجموع ساعات التأخير مساوياً لعدد ساعات يوم العمل، يتم تلقائياً احتساب خصم يعادل يوم غياب كامل.</p>
                            </div>
                        </div>

                        <h4 class="font-bold text-sm text-slate-800 mt-6 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                            📍 موقع الشركة (GPS)
                        </h4>

                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-xl px-5 py-4">
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-[10px] text-blue-500 font-bold mb-1.5">خط العرض (Latitude)</label>
                                    <input type="text" name="company_latitude" form="settings-form" value="{{ $settings['company_latitude'] ?? '' }}" placeholder="24.7136" class="w-full bg-white border border-blue-200 rounded-xl px-3 py-2.5 text-sm font-bold text-slate-800 outline-none focus:ring-2 focus:ring-blue-400 text-center" dir="ltr">
                                </div>
                                <div>
                                    <label class="block text-[10px] text-blue-500 font-bold mb-1.5">خط الطول (Longitude)</label>
                                    <input type="text" name="company_longitude" form="settings-form" value="{{ $settings['company_longitude'] ?? '' }}" placeholder="46.6753" class="w-full bg-white border border-blue-200 rounded-xl px-3 py-2.5 text-sm font-bold text-slate-800 outline-none focus:ring-2 focus:ring-blue-400 text-center" dir="ltr">
                                </div>
                            </div>
                            <div class="flex items-center justify-between bg-white border border-blue-200 rounded-xl px-4 py-2.5">
                                <span class="text-xs font-semibold text-blue-600">نطاق السماح</span>
                                <div class="flex items-center gap-2">
                                    <input type="number" name="company_location_radius" form="settings-form" value="{{ $settings['company_location_radius'] ?? '200' }}" class="w-20 bg-blue-50 border border-blue-200 rounded-lg text-center text-sm font-bold text-slate-800 p-1.5 outline-none focus:ring-2 focus:ring-blue-400">
                                    <span class="text-xs font-bold text-blue-600">متر</span>
                                </div>
                            </div>
                            <p class="text-[10px] text-blue-400 mt-2.5 text-center">💡 احصل على الإحداثيات من خرائط Google بالضغط على موقع الشركة</p>
                        </div>
                    </div>

                    <!-- Left: Rules -->
                    <div>
                        <h4 class="font-bold text-sm text-slate-800 mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                            قواعد الحضور والانصراف
                        </h4>

                        <div class="space-y-4">
                            <!-- Rule: Morning grace -->
                            <div class="flex items-start gap-3">
                                <input type="hidden" name="grace_period" form="settings-form" value="0">
                                <input type="checkbox" name="grace_period" form="settings-form" value="1" {{ ($settings['grace_period'] ?? '1') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-blue-500 rounded cursor-pointer mt-0.5">
                                <div>
                                    <div class="text-sm font-bold text-slate-700">فترة السماح الصباحية</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">تمديد 15 دقيقة تأخير مسموح بها قبل تسجيل المخالفة</div>
                                </div>
                            </div>

                            <!-- Rule: Smart checkout -->
                            <div class="flex items-start gap-3">
                                <input type="hidden" name="smart_checkout" form="settings-form" value="0">
                                <input type="checkbox" name="smart_checkout" form="settings-form" value="1" {{ ($settings['smart_checkout'] ?? '0') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-blue-500 rounded cursor-pointer mt-0.5">
                                <div>
                                    <div class="text-sm font-bold text-slate-500">تسجيل الخروج الذكي</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">تحديد الموقع الجغرافي عند بصمة الخروج</div>
                                </div>
                            </div>

                            <!-- Rule: Manager alerts -->
                            <div class="flex items-start gap-3">
                                <input type="hidden" name="manager_alerts" form="settings-form" value="0">
                                <input type="checkbox" name="manager_alerts" form="settings-form" value="1" {{ ($settings['manager_alerts'] ?? '1') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-blue-500 rounded cursor-pointer mt-0.5">
                                <div>
                                    <div class="text-sm font-bold text-slate-700">تنبيهات المدراء</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">إرسال إشعار فوري عند تغيب أي موظف</div>
                                </div>
                            </div>

                            <!-- Rule: Overtime approval -->
                            <div class="flex items-start gap-3">
                                <input type="hidden" name="overtime_approval" form="settings-form" value="0">
                                <input type="checkbox" name="overtime_approval" form="settings-form" value="1" {{ ($settings['overtime_approval'] ?? '1') == '1' ? 'checked' : '' }} class="w-5 h-5 accent-blue-500 rounded cursor-pointer mt-0.5">
                                <div>
                                    <div class="text-sm font-bold text-slate-700">اعتماد العمل الإضافي</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">احتساب الساعات الزائدة تلقائياً بعد موافقة المدير</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button at Bottom -->
            <div class="flex justify-center mt-6">
                <button type="submit" form="settings-form" class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-xl font-bold flex items-center gap-2 transition-colors shadow-md text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" /></svg>
                    حفظ جميع الإعدادات
                </button>
            </div>
            </form>
        </div>

        <!-- Left Column: Quick Settings + Admin Card -->
        <div class="w-full lg:w-72 order-1 lg:order-2 flex-shrink-0 space-y-6">
            
            <!-- Quick Settings Panel -->
            <div class="bg-[#0f4c47] rounded-2xl p-6 text-white shadow-sm mt-4">
                
                <h3 class="font-bold text-base mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-emerald-400"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                    إعدادات سريعة
                </h3>

                <div class="space-y-5">
                    <!-- Toggle 1: 2FA -->
                    <label class="flex items-center justify-between cursor-pointer group">
                        <span class="text-sm font-medium text-white/90 group-hover:text-white transition">تفعيل تسجيل الدخول الثنائي (2FA)</span>
                        <input type="hidden" name="two_factor_auth" form="settings-form" value="0">
                        <div class="relative w-11 h-6 rounded-full transition-colors shadow-inner" style="background-color: {{ ($settings['two_factor_auth'] ?? '1') == '1' ? '#3b82f6' : 'rgba(255,255,255,0.2)' }}">
                            <input type="checkbox" name="two_factor_auth" form="settings-form" value="1" {{ ($settings['two_factor_auth'] ?? '1') == '1' ? 'checked' : '' }} onchange="this.parentElement.style.backgroundColor = this.checked ? '#3b82f6' : 'rgba(255,255,255,0.2)'; this.nextElementSibling.style.transform = this.checked ? 'translateX(-20px)' : 'translateX(0)'" style="opacity:0; position:absolute; inset:0; width:100%; height:100%; cursor:pointer; z-index:10; margin:0;">
                            <div class="absolute top-[2px] right-[2px] w-5 h-5 bg-white rounded-full shadow transition-transform" style="transform: {{ ($settings['two_factor_auth'] ?? '1') == '1' ? 'translateX(-20px)' : 'translateX(0)' }}"></div>
                        </div>
                    </label>

                    <!-- Toggle 2: Remote Work -->
                    <label class="flex items-center justify-between cursor-pointer group">
                        <span class="text-sm font-medium text-white/90 group-hover:text-white transition">السماح بالعمل عن بعد</span>
                        <input type="hidden" name="remote_work" form="settings-form" value="0">
                        <div class="relative w-11 h-6 rounded-full transition-colors shadow-inner" style="background-color: {{ ($settings['remote_work'] ?? '1') == '1' ? '#3b82f6' : 'rgba(255,255,255,0.2)' }}">
                            <input type="checkbox" name="remote_work" form="settings-form" value="1" {{ ($settings['remote_work'] ?? '1') == '1' ? 'checked' : '' }} onchange="this.parentElement.style.backgroundColor = this.checked ? '#3b82f6' : 'rgba(255,255,255,0.2)'; this.nextElementSibling.style.transform = this.checked ? 'translateX(-20px)' : 'translateX(0)'" style="opacity:0; position:absolute; inset:0; width:100%; height:100%; cursor:pointer; z-index:10; margin:0;">
                            <div class="absolute top-[2px] right-[2px] w-5 h-5 bg-white rounded-full shadow transition-transform" style="transform: {{ ($settings['remote_work'] ?? '1') == '1' ? 'translateX(-20px)' : 'translateX(0)' }}"></div>
                        </div>
                    </label>

                    <!-- Toggle 3: Weekly Reports -->
                    <label class="flex items-center justify-between cursor-pointer group">
                        <span class="text-sm font-medium text-white/90 group-hover:text-white transition">إرسال تقارير أسبوعية تلقائية</span>
                        <input type="hidden" name="auto_weekly_reports" form="settings-form" value="0">
                        <div class="relative w-11 h-6 rounded-full transition-colors shadow-inner" style="background-color: {{ ($settings['auto_weekly_reports'] ?? '0') == '1' ? '#3b82f6' : 'rgba(255,255,255,0.2)' }}">
                            <input type="checkbox" name="auto_weekly_reports" form="settings-form" value="1" {{ ($settings['auto_weekly_reports'] ?? '0') == '1' ? 'checked' : '' }} onchange="this.parentElement.style.backgroundColor = this.checked ? '#3b82f6' : 'rgba(255,255,255,0.2)'; this.nextElementSibling.style.transform = this.checked ? 'translateX(-20px)' : 'translateX(0)'" style="opacity:0; position:absolute; inset:0; width:100%; height:100%; cursor:pointer; z-index:10; margin:0;">
                            <div class="absolute top-[2px] right-[2px] w-5 h-5 bg-white rounded-full shadow transition-transform" style="transform: {{ ($settings['auto_weekly_reports'] ?? '0') == '1' ? 'translateX(-20px)' : 'translateX(0)' }}"></div>
                        </div>
                    </label>
                </div>

                <p class="text-[10px] text-white/30 leading-relaxed border-t border-white/10 pt-4 mt-6">
                    تغيير هذه الإعدادات سيؤثر على جميع الموظفين المسجلين في النظام على الفور.
                </p>
            </div>

            <!-- Admin Profile Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-white font-bold text-lg shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=115e59&color=fff" alt="Admin" class="w-full h-full rounded-full object-cover">
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">{{ auth()->user()->name ?? 'مدير النظام' }}</h4>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email ?? 'admin@hr.com' }}</p>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
