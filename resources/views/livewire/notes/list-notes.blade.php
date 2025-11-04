<div>
    {{-- Header dengan judul dan tombol aksi --}}
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-200">
        <h2 class="text-3xl font-bold text-gray-800">🗒️ Semua Catatan</h2>
        <button class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-75 transition-transform transform hover:scale-105">
             <a href={{ route('notes.create')}}>
            Buat Catatan Baru
           </a>
        </button>
    </div>

    @if($notes->isEmpty())
        {{-- Tampilan "Empty State" yang lebih menarik saat tidak ada catatan --}}
        <div class="text-center py-16 px-6 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
            </svg>
            <h3 class="mt-2 text-xl font-semibold text-gray-900">Belum ada catatan</h3>
            <p class="mt-1 text-gray-500">Ayo buat catatan pertamamu!</p>
        </div>
    @else
        {{-- Grid untuk menampilkan daftar catatan --}}
        <div class="space-y-4">
            @foreach($notes as $note)
                {{-- Menggunakan key untuk optimasi rendering di Livewire --}}
                <div wire:key="{{ $note->id }}" class="flex items-start justify-between p-5 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg hover:border-indigo-300 transition-all duration-300">
                    <div class="flex-grow">
                        <h3 class="text-xl font-bold text-gray-900">{{ $note->title }}</h3>
                        <p class="mt-2 text-gray-600 leading-relaxed">{{ $note->desc }}</p>
                        <small class="mt-3 block text-gray-400 font-mono text-xs">
                            Dibuat: {{ $note->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>
                    
                    {{-- Tombol Aksi (Edit & Hapus) di sebelah kanan --}}
                    <div class="flex items-center space-x-3 ml-4 flex-shrink-0">
                        {{-- Tombol Edit --}}
                        <button wire:click="editNote({{ $note->id }})" class="p-2 text-gray-500 hover:text-indigo-600 rounded-full hover:bg-indigo-100 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <span class="sr-only">Edit</span>
                            {{-- Ikon Pensil (Heroicons) --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        
                        {{-- Tombol Hapus --}}
                        <button wire:click="confirmDelete({{ $note->id }})" class="p-2 text-gray-500 hover:text-red-600 rounded-full hover:bg-red-100 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">
                            <span class="sr-only">Hapus</span>
                            {{-- Ikon Tong Sampah (Heroicons) --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

