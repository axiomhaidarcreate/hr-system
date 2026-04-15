<x-layouts.app>
    
    <!-- Top Breadcrumb / Title -->
    <div class="mb-2 text-sm text-slate-500">
        <a href="#" class="hover:text-primary transition">الرئيسية</a> / 
        <span class="text-slate-800 font-bold">التقارير والتحليلات</span>
    </div>

    <!-- Page Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">التقارير والتحليلات</h2>
            <p class="text-slate-500 mt-1">نظرة شاملة على أداء القوى العاملة والنمو المؤسسي والمصروفات التشغيلية.</p>
        </div>
        <div class="flex items-center gap-3 self-start md:self-auto">
            <button class="bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 rounded-xl font-semibold border border-slate-200 shadow-sm flex items-center gap-2 transition-colors text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-emerald-600"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                Excel
            </button>
            <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-xl font-semibold shadow-sm flex items-center gap-2 transition-colors text-sm">
                تصدير PDF
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
        
        <x-stat-card title="معدل الدوران" value="{{ $turnoverRate }}%" trend="" trendType="down" iconBg="bg-red-50" iconColor="text-red-500">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
        </x-stat-card>

        <x-stat-card title="متوسط الرواتب" value="{{ number_format($averageSalary) }} ر.س" trend="" trendType="down" iconBg="bg-orange-50" iconColor="text-orange-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
        </x-stat-card>

        <x-stat-card title="معدل الحضور" value="{{ $attendanceRate }}%" trend="" trendType="up" iconBg="bg-indigo-50" iconColor="text-indigo-500">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008z" /></svg>
        </x-stat-card>

        <x-stat-card title="إجمالي الموظفين" value="{{ $totalEmployees }}" trend="" trendType="up" iconBg="bg-primary-light" iconColor="text-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </x-stat-card>

    </div>

    <!-- Middle Row Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-6 mb-8">
        
        <!-- Doughnut Chart (Salary Distribution) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between items-center text-center relative h-[420px]">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">توزيع مصروفات الرواتب</h3>
                <p class="text-xs text-slate-400 mt-1">حسب الأقسام الإدارية</p>
            </div>
            <div class="relative w-48 h-48 my-4">
                <canvas id="salaryDoughnut"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-xl font-bold text-slate-800">الأقسام</span>
                </div>
            </div>
            <div class="w-full space-y-3 px-4 max-h-32 overflow-y-auto">
                @foreach($salaryDistList as $dist)
                <div class="flex justify-between items-center text-sm">
                    <div class="flex items-center gap-2 text-slate-600 font-medium"><span class="w-3 h-3 rounded-full inline-block" style="background-color: {{ $dist['color'] }}"></span> {{ $dist['name'] }}</div>
                    <span class="font-bold text-slate-800">{{ number_format($dist['amount']) }} ر.س</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Attendance Bar Chart -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100 h-[420px] flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">اتجاهات الحضور</h3>
                    <p class="text-xs text-slate-400 mt-1">مقارنة أسبوعية لمعدلات الانضباط</p>
                </div>
                <button class="text-xs bg-slate-50 border border-slate-200 text-slate-600 hover:bg-slate-100 px-4 py-1.5 rounded-lg transition-colors">
                    آخر 7 أيام
                </button>
            </div>
            <div class="relative flex-1 w-full mt-4">
                <canvas id="attendanceBar"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Chart: Career Growth -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-8 h-[400px] flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="font-bold text-slate-800 text-lg">نمو الكادر الوظيفي</h3>
                <p class="text-xs text-slate-400 mt-1">تحليل التوظيف السنوي التراكمي</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-medium text-slate-500">
                <div class="flex items-center gap-1.5"><span class="w-3 h-1 bg-primary inline-block rounded"></span> 2024</div>
                <div class="flex items-center gap-1.5"><span class="w-3 h-1 bg-indigo-400 inline-block rounded"></span> 2023</div>
            </div>
        </div>
        <div class="relative flex-1 w-full mt-2">
            <canvas id="growthChart"></canvas>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Doughnut Chart
            new Chart(document.getElementById('salaryDoughnut').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($salaryDistLabels) !!},
                    datasets: [{
                        data: {!! json_encode($salaryDistValues) !!},
                        backgroundColor: {!! json_encode($salaryDistColors) !!},
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    cutout: '75%',
                    plugins: { legend: { display: false }, tooltip: { bodyFont: { family: "'Cairo'" }, titleFont: { family: "'Cairo'" } } }
                }
            });

            // Attendance Bar Chart
            new Chart(document.getElementById('attendanceBar').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($attendanceDays) !!},
                    datasets: [
                        {
                            label: 'حضور',
                            data: {!! json_encode($attendancePresents) !!},
                            backgroundColor: '#115e59',
                            borderRadius: 4,
                            barPercentage: 0.6
                        },
                        {
                            label: 'غياب',
                            data: {!! json_encode($attendanceAbsents) !!},
                            backgroundColor: '#e2e8f0',
                            borderRadius: 4,
                            barPercentage: 0.6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { family: "'Cairo'" }, color: '#64748b' } },
                        y: { display: false, grid: { display: false } }
                    }
                }
            });

            // Staff Growth Area Chart
            const gCtx = document.getElementById('growthChart').getContext('2d');
            const grad1 = gCtx.createLinearGradient(0, 0, 0, 300);
            grad1.addColorStop(0, 'rgba(17, 94, 89, 0.15)');
            grad1.addColorStop(1, 'rgba(17, 94, 89, 0)');

            new Chart(gCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($growthLabels) !!},
                    datasets: [
                        {
                            label: new Date().getFullYear().toString(),
                            data: {!! json_encode($growthData) !!},
                            borderColor: '#115e59',
                            backgroundColor: grad1,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false, color: '#f1f5f9' }, ticks: { font: { family: "'Cairo'" }, color: '#94a3b8' } },
                        y: { display: false }
                    }
                }
            });
        });
    </script>
</x-layouts.app>
