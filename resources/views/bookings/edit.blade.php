<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 uppercase tracking-tight">
            {{ __('Edit Reservasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100 p-8">
                
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-blue-600">Informasi Ruangan</h3>
                    <p class="text-gray-500 italic">"{{ $booking->room->name }}"</p>
                </div>

                <form action="{{ route('bookings.update', $booking->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="start_time" :value="__('Waktu Mulai')" />
                        <input id="start_time" name="start_time" type="datetime-local" 
                               value="{{ date('Y-m-d\TH:i', strtotime($booking->start_time)) }}"
                               class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm" required />
                        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
                    </div>

                    <div>
                        <x-input-label for="end_time" :value="__('Waktu Selesai')" />
                        <input id="end_time" name="end_time" type="datetime-local" 
                               value="{{ date('Y-m-d\TH:i', strtotime($booking->end_time)) }}"
                               class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-xl shadow-sm" required />
                        <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                        <a href="{{ route('bookings.index') }}" class="text-sm text-gray-500 hover:underline">
                            Kembali
                        </a>
                        <x-primary-button class="bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-100">
                            {{ __('Simpan Perubahan') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
