<x-app-layout>
    <x-slot name="header">Manajemen Pengguna</x-slot>
    @if (session('success'))
        <div
            class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-xs font-bold uppercase tracking-tight flex items-center gap-2">
            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    <div class="flex flex-col gap-4 mb-6">

        <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-black text-gray-800 tracking-tight uppercase text-xs">Kontrol Otoritas Akun</h2>
                <p class="text-[11px] text-gray-400 font-medium mt-0.5">Kelola hak akses pengguna, verifikasi
                    pendaftaran
                    akun baru, dan audit keamanan identitas</p>
            </div>


            <form action="" method="GET" class="flex flex-wrap items-center gap-2 w-full xl:w-auto">

                <select name="role" onchange="this.form.submit()"
                    class="text-[11px] font-bold text-gray-600 px-3 py-2 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500">
                    <option value="">Semua Peran (Role)</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staf" {{ request('role') == 'staf' ? 'selected' : '' }}>Staf</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>

                <div class="relative flex items-center min-w-[240px]">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau email pengguna..."
                        class="text-[11px] pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 font-medium w-full">
                    <button type="submit"
                        class="absolute right-2.5 text-gray-400 hover:text-gray-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602z" />
                        </svg>
                    </button>
                </div>
                @if (request('search') || request('role'))
                    <a href="/admin/manajemen-user"
                        class="text-[10px] font-black uppercase text-red-500 hover:underline">
                        Reset
                    </a>
                @endif
            </form>
        </div>
        <div class="flex justify-end">
            <a href="{{ route('admin.users.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-xl text-xs font-bold uppercase">
                Tambah User
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50/70">
                    <tr>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Identitas Pengguna</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Email Sistem</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Peran (Role)</th>
                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Tanggal Bergabung</th>
                        <th class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            Opsi Kontrol</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-50">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50/30 transition text-xs text-gray-700">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-black text-[11px] uppercase">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="block font-black text-gray-800">{{ $user->name }}</span>
                                        <span class="block text-[10px] text-gray-400 font-medium">ID:
                                            #{{ $user->id }}</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-600">
                                {{ $user->email }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                @if (auth()->id() === $user->id)
                                    <span
                                        class="text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider bg-red-50 text-red-600 border border-red-200">
                                        {{ $user->role }}
                                    </span>
                                @else
                                    {{-- Parameter ke-4 kita masukkan fungsi route() asli milik Laravel --}}
                                    <button type="button"
                                        onclick="bukaAksiUbahRole({{ $user->id }}, '{{ $user->name }}', '{{ $user->role }}', '{{ route('admin.update-role', $user->id) }}')"
                                        class="text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wider transition-all duration-200 focus:outline-none
            {{ $user->role == 'admin' ? 'bg-red-50 text-red-600 border border-red-200 hover:bg-red-100' : '' }}
            {{ $user->role == 'staf' ? 'bg-amber-50 text-amber-600 border border-amber-200 hover:bg-amber-100' : '' }}
            {{ $user->role == 'user' ? 'bg-gray-100 text-gray-600 border border-gray-200 hover:bg-gray-200' : '' }}">
                                        {{ $user->role }}
                                    </button>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-500">
                                {{ \Carbon\Carbon::parse($user->created_at)->translatedFormat('d M Y') }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-center font-bold">
                                @if (auth()->id() === $user->id)
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Akun
                                        Anda</span>
                                @else
                                    <div class="flex items-center justify-center gap-2">

                                        <div x-data="{
                                            showModal: false,
                                            userId: null,
                                            userName: '',
                                            userEmail: ''
                                        }">

                                            <table ...>
                                                <button type="button"
                                                    @click="showModal = true; userId = {{ $user->id }}; userName = '{{ addslashes($user->name) }}'; userEmail = '{{ $user->email }}'"
                                                    class="px-3 py-1 bg-white border border-gray-200 hover:bg-blue-50 hover:border-blue-200 text-blue-500 rounded-lg text-[10px] font-black uppercase tracking-tight transition shadow-xs">
                                                    Edit
                                                </button>
                                            </table>

                                            @include('admin.edit_user')
                                        </div>
                                        <form id="form-hapus-{{ $user->id }}"
                                            action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                onclick="konfirmasiHapus({{ $user->id }}, '{{ $user->name }}')"
                                                class="px-3 py-1 bg-white border border-gray-200 hover:bg-red-50 hover:border-red-200 text-red-500 rounded-lg text-[10px] font-black uppercase tracking-tight transition shadow-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <form id="form-perubahan-role" method="POST" action="" class="hidden">
        @csrf
        @method('PATCH')
        <input type="hidden" name="role" id="input-role-baru">
    </form>
    @include('admin.edit_user')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Tambahkan parameter targetUrl di akhir fungsi
        function bukaAksiUbahRole(userId, userName, roleSaatIni, targetUrl) {
            Swal.fire({
                title: 'Ganti Peran Otoritas',
                text: `Pilih jenis peran baru untuk akun ${userName}:`,
                icon: 'info',
                input: 'select',
                inputOptions: {
                    'user': 'USER',
                    'staf': 'STAF',
                    'admin': 'ADMIN'
                },
                inputValue: roleSaatIni,
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#d1d5db',
                confirmButtonText: 'Simpan & Perbarui',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    title: 'text-sm font-black text-gray-800 uppercase tracking-tight',
                    input: 'text-xs font-bold text-gray-700 bg-white border border-gray-200 rounded-xl'
                }
            }).then((hasilPilihan) => {
                if (hasilPilihan.isConfirmed && hasilPilihan.value) {
                    const roleBaru = hasilPilihan.value;

                    if (roleBaru === roleSaatIni) return;

                    const form = document.getElementById('form-perubahan-role');
                    const inputRole = document.getElementById('input-role-baru');

                    // LANGSUNG GUNAKAN URL AMAN DARI LARAVEL
                    form.action = targetUrl;
                    inputRole.value = roleBaru;

                    form.submit();
                }
            });
        }
    </script>

    <script>
        function konfirmasiHapus(userId, userName) {
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: `Apakah Anda yakin ingin menghapus akun ${userName} secara permanen dari sistem?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Warna Merah Tailwind (bg-red-500) untuk aksi hapus
                cancelButtonColor: '#d1d5db', // Warna Abu-abu border halus
                confirmButtonText: 'Ya, Hapus Akun',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl', // Agar kelengkungan kotak pop-up serasi dengan dashboard Abang
                    title: 'text-sm font-black text-gray-800 uppercase tracking-tight',
                    htmlContainer: 'text-xs text-gray-400 font-medium'
                }
            }).then((result) => {
                // Jika Admin menekan tombol 'Ya, Hapus Akun', form terkait langsung di-submit
                if (result.isConfirmed) {
                    document.getElementById(`form-hapus-${userId}`).submit();
                }
            });
        }
    </script>
</x-app-layout>
