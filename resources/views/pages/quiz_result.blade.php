@extends('layouts.app', ['title' => 'Hasil & Pembahasan Quiz'])

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">
    
    <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 sm:p-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-1 text-center">Hasil Kuis Anda</h1>
        <p class="text-center text-sm text-gray-500 mb-6">{{ $attempt->submitted_at->translatedFormat('l, d M Y • H:i') }} — predikat <b>{{ $attempt->predikat() }}</b></p>

        @if($nilai >= 80)
            <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-6 text-center font-medium border border-green-200">
                🎉 Luar biasa! Anda sangat menguasai materi Geospasial!
            </div>
        @elseif($nilai >= 60)
            <div class="bg-blue-50 text-blue-700 p-4 rounded-xl mb-6 text-center font-medium border border-blue-200">
                👍 Bagus! Namun masih ada ruang untuk belajar lagi.
            </div>
        @else
            <div class="bg-orange-50 text-orange-700 p-4 rounded-xl mb-6 text-center font-medium border border-orange-200">
                💪 Jangan menyerah! Yuk, pelajari lagi pembahasannya di bawah ini.
            </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-blue-50 border border-blue-100 text-center">
                <div class="text-sm text-blue-600 font-semibold mb-1">Skor Akhir</div>
                <div class="text-4xl font-black text-blue-700">{{ $nilai }}</div>
            </div>
            <div class="p-5 rounded-xl bg-green-50 border border-green-100 text-center">
                <div class="text-sm text-green-600 font-semibold mb-1">Benar</div>
                <div class="text-3xl font-extrabold text-green-600">{{ $benar }}</div>
            </div>
            <div class="p-5 rounded-xl bg-red-50 border border-red-100 text-center">
                <div class="text-sm text-red-600 font-semibold mb-1">Salah</div>
                <div class="text-3xl font-extrabold text-red-600">{{ $salah }}</div>
            </div>
            <div class="p-5 rounded-xl bg-gray-50 border border-gray-200 text-center">
                <div class="text-sm text-gray-600 font-semibold mb-1">Total Soal</div>
                <div class="text-3xl font-extrabold text-gray-900">{{ $total }}</div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('quiz.intro') }}" class="inline-flex justify-center items-center px-8 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Ulangi Quiz
            </a>
            <a href="{{ route('materi.index') }}" class="inline-flex justify-center items-center px-8 py-3 ml-0 sm:ml-4 mt-4 sm:mt-0 rounded-xl bg-white border-2 border-gray-200 text-gray-700 font-bold hover:bg-gray-50 transition-colors">
                Baca Materi
            </a>
        </div>
    </div>

    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-900">Review & Pembahasan</h2>
        <p class="text-gray-500">Pelajari kesalahan Anda untuk pemahaman yang lebih baik.</p>
    </div>

    <div class="space-y-6">
        @foreach($detail as $index => $item)
            <div class="bg-white rounded-2xl shadow-sm border-l-4 {{ $item['isBenar'] ? 'border-l-green-500 border-t border-r border-b border-gray-100' : 'border-l-red-500 border-t border-r border-b border-gray-100' }} overflow-hidden">
                
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-bold text-gray-500 uppercase tracking-wider">Soal {{ $index + 1 }}</span>
                        @if($item['isBenar'])
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                BENAR
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                SALAH
                            </span>
                        @endif
                    </div>

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $item['pertanyaan'] }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-200">
                            <span class="block text-xs text-gray-500 mb-1.5 font-medium">Jawaban Anda:</span>
                            @if($item['pilih_huruf'])
                                <div class="flex items-start">
                                    <span class="font-black text-gray-800 mr-2">{{ $item['pilih_huruf'] }}.</span>
                                    <span class="font-semibold text-gray-700 leading-snug">{{ $item['pilih_teks'] }}</span>
                                </div>
                            @else
                                <span class="font-bold text-gray-400 italic">Tidak dijawab</span>
                            @endif
                        </div>
                        <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-100">
                            <span class="block text-xs text-blue-600 mb-1.5 font-medium">Kunci Jawaban:</span>
                            <div class="flex items-start">
                                <span class="font-black text-blue-700 mr-2">{{ $item['jawaban_huruf'] }}.</span>
                                <span class="font-semibold text-blue-800 leading-snug">{{ $item['jawaban_teks'] }}</span>
                            </div>
                        </div>
                    </div>
                    @if(!empty($item['pembahasan']))
                        <div class="mt-4 bg-[#f8fafc] border border-gray-200 rounded-xl p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mt-0.5">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="ml-3">
                                    <h4 class="text-sm font-bold text-gray-800 mb-1">Pembahasan:</h4>
                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        {{ $item['pembahasan'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 text-xs text-gray-400 italic">
                            *Belum ada penjelasan detail untuk soal ini.
                        </div>
                    @endif

                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection