<header style="position:sticky; top:0; z-index:40; background:white; border-bottom:1px solid #f1f5f9; height:4.5rem; display:flex; align-items:center; justify-content:space-between; padding:0 2rem; box-shadow:0 1px 3px rgba(0,0,0,0.04);">

    {{-- Left side: mobile menu + search --}}
    <div style="display:flex; align-items:center; gap:1rem; flex:1;">

        {{-- Search --}}
        <div style="position:relative; max-width:22rem; width:100%;">
            <div style="position:absolute; top:50%; right:0.75rem; transform:translateY(-50%); color:#94a3b8; pointer-events:none;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1rem; height:1rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <input type="text" placeholder="بحث..." style="width:100%; background:#f8fafc; border:1px solid #e2e8f0; border-radius:0.75rem; padding:0.5rem 2.25rem 0.5rem 0.75rem; font-size:0.8rem; font-family:inherit; color:#334155; outline:none;" />
        </div>

        {{-- Page title center --}}
        <div style="flex:1; text-align:center; font-weight:600; font-size:0.95rem; color:#334155; display:none;" class="md:block">
            نظام إدارة الموارد
        </div>
    </div>

    {{-- Right side: notifications + profile --}}
    <div style="display:flex; align-items:center; gap:0.75rem;">

        {{-- Settings icon --}}
        <a href="{{ route('settings.index') }}" style="background:none; border:none; cursor:pointer; color:#94a3b8; padding:0.4rem; border-radius:50%; display:flex;">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.25rem; height:1.25rem;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.893.149c-.425.07-.765.383-.93.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.107-1.204l-.527-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </a>

        {{-- Bell / notifications --}}
        <div style="position:relative;">
            <button onclick="document.getElementById('notif-dropdown').style.display = document.getElementById('notif-dropdown').style.display === 'none' ? 'block' : 'none'" style="background:none; border:none; cursor:pointer; color:#94a3b8; padding:0.4rem; border-radius:50%; display:flex; position:relative;">
                <span style="position:absolute; top:0.3rem; right:0.3rem; width:0.5rem; height:0.5rem; background:#ef4444; border-radius:50%; border:2px solid white;"></span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.25rem; height:1.25rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
            </button>
            
            <div id="notif-dropdown" style="display:none; position:absolute; top:130%; left:0; width:16rem; background:white; border:1px solid #e2e8f0; border-radius:1rem; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1); padding:1rem; z-index:50;">
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:0.75rem; margin-bottom:0.5rem;">
                    <h4 style="font-size:0.85rem; font-weight:700; color:#1e293b; margin:0;">الإشعارات</h4>
                    <span style="font-size:0.7rem; color:#ef4444; background:#fef2f2; padding:0.1rem 0.4rem; border-radius:1rem; font-weight:600;">٢ جديد</span>
                </div>
                <div style="text-align:center; padding:1.5rem 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:2rem; height:2rem; margin:0 auto 0.5rem auto; color:#cbd5e1;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    <p style="font-size:0.75rem; color:#64748b;">تم قراءة جميع الإشعارات السابقة</p>
                </div>
            </div>
        </div>

    </div>
</header>
