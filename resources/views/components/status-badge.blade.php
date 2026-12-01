@props(['status'])
@php
    $kelas = match ($status) {
        'diterima' => 'bg-[#E1ECFB] text-[#17458F]',
        'diproses' => 'bg-[#FFF0D1] text-[#7A4B00]',
        'selesai'  => 'bg-[#DDF3E4] text-[#14532D]',
        default    => 'bg-gray-100 text-gray-700',
    };
@endphp
<span class="inline-block rounded-full px-3 py-1 text-[13px] font-semibold {{ $kelas }}">{{ ucfirst($status) }}</span>
