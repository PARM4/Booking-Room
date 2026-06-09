<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Log Aktivitas Sistem
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-sm font-black uppercase tracking-wider text-gray-800">
                        Riwayat Aktivitas Pengguna
                    </h3>

                    <p class="text-xs text-gray-400 mt-1">
                        Menampilkan seluruh aktivitas yang dilakukan pengguna pada sistem.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead>
                            <tr
                                class="bg-gray-50 border-b border-gray-100 text-[10px] uppercase tracking-wider text-gray-500">

                                <th class="px-6 py-4 w-20">No</th>
                                <th class="px-6 py-4">Pengguna</th>
                                <th class="px-6 py-4">Aktivitas</th>
                                <th class="px-6 py-4">Deskripsi</th>
                                <th class="px-6 py-4 w-52">Waktu</th>

                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-50 text-sm">

                            @forelse($logs as $index => $log)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 font-semibold text-gray-700">
                                        {{ $logs->firstItem() + $index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-800">
                                            {{ $log->user->name ?? 'User Dihapus' }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 text-xs font-bold">
                                            {{ $log->activity }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $log->description }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500 text-xs">
                                        {{ $log->created_at->format('d M Y H:i') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5"
                                        class="px-6 py-12 text-center text-gray-400 italic">

                                        Belum ada aktivitas yang tercatat.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                <div class="p-4 border-t border-gray-100">
                    {{ $logs->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>