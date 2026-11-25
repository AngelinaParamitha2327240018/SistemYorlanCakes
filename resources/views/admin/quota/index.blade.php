@extends('layouts.yorlan')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-serif font-bold text-berry">Kelola Kuota Produksi</h1>
        <p class="text-gray-600 mt-1">Pantau kapasitas produksi harian dalam poin kerumitan untuk 14 hari ke depan.</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-rose-100 shadow-sm space-y-4">
        <div class="grid grid-cols-1 divide-y divide-gray-100">
            @foreach($calendarQuota as $day)
            <div class="py-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="w-48">
                    <div class="text-sm font-bold text-gray-900">{{ $day['day_name'] }}</div>
                    <div class="text-xs text-gray-500">{{ $day['formatted_date'] }}</div>
                    @if($day['is_below_lead'])
                        <span class="text-[10px] text-gray-400 font-medium">Batas minimal H-2</span>
                    @endif
                </div>

                <div class="flex-1 w-full max-w-md">
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-medium text-gray-700">Terpakai: <strong>{{ $day['used'] }}</strong> / {{ $day['capacity'] }} Poin</span>
                        <span class="font-bold {{ $day['is_full'] ? 'text-red-600' : 'text-emerald-700' }}">{{ $day['status_label'] }}</span>
                    </div>
                    @php
                        $pct = $day['capacity'] > 0 ? min(100, round(($day['used'] / $day['capacity']) * 100)) : 100;
                        $barColor = $pct >= 100 ? 'bg-red-500' : ($pct >= 75 ? 'bg-amber-500' : 'bg-emerald-500');
                    @endphp
                    <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                        <div class="{{ $barColor }} h-2.5 rounded-full transition-all duration-300" style="width: {{ $pct }}%"></div>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <form action="{{ route('admin.quota.update-capacity', $day['date']) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="delta" value="-5">
                        <button type="submit" title="Kurangi 5 kapasitas" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">-5</button>
                    </form>
                    <form action="{{ route('admin.quota.update-capacity', $day['date']) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="delta" value="-1">
                        <button type="submit" title="Kurangi 1 kapasitas" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">-1</button>
                    </form>
                    <span class="text-xs font-bold text-gray-800 px-2">{{ $day['capacity'] }}p</span>
                    <form action="{{ route('admin.quota.update-capacity', $day['date']) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="delta" value="1">
                        <button type="submit" title="Tambah 1 kapasitas" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-berry text-xs font-bold transition">+1</button>
                    </form>
                    <form action="{{ route('admin.quota.update-capacity', $day['date']) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="delta" value="5">
                        <button type="submit" title="Tambah 5 kapasitas" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-berry text-xs font-bold transition">+5</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
