<table class="w-full text-left border-collapse text-xs">
    <thead>
        <tr class="border-b border-slate-200 bg-slate-50/70 text-slate-500 font-bold uppercase tracking-wider">
            <th class="py-3.5 px-4">No</th>
            <th class="py-3.5 px-4">Karyawan &amp; Akun</th>
            <th class="py-3.5 px-4">Posisi &amp; Divisi</th>
            <th class="py-3.5 px-4">Absensi 30 Hari</th>
            <th class="py-3.5 px-4">Skor Akhir</th>
            <th class="py-3.5 px-4">Kelayakan Kontrak &amp; Alasan Sistem</th>
            <th class="py-3.5 px-4 text-right">Berkas</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
        @foreach($acceptedEmployees as $emp)
            @php $ev = $emp->training_eval ?? null; @endphp
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-3.5 px-4 text-slate-500 align-top">{{ $loop->iteration }}</td>
                <td class="py-3.5 px-4 align-top">
                    <p class="font-bold text-slate-900">{{ $emp->full_name }}</p>
                    <p class="font-mono text-[11px] text-slate-500">NIK: {{ $emp->nik }}</p>
                    <p class="font-mono text-[11px] text-slate-500">{{ $emp->user->email ?? '-' }}</p>
                </td>
                <td class="py-3.5 px-4 align-top">
                    <p class="font-bold text-slate-900">{{ $emp->jobVacancy->title ?? '-' }}</p>
                    <p class="text-slate-500">Divisi {{ $emp->jobVacancy->division ?? '-' }}</p>
                </td>
                <td class="py-3.5 px-4 align-top">
                    <p class="font-bold text-emerald-700">{{ $ev['present_days'] ?? 0 }}/30 Hadir ({{ $ev['attendance_percent'] ?? 0 }}%)</p>
                    <p class="text-red-600 text-[11px]">{{ $ev['absent_days'] ?? 0 }} Tidak Hadir</p>
                    <p class="text-slate-500 text-[11px]">Modul: {{ $ev['completed_modules'] ?? 0 }}/{{ $ev['total_modules'] ?? 0 }}</p>
                </td>
                <td class="py-3.5 px-4 align-top">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg font-extrabold text-sm {{ ($ev['final_score'] ?? 0) >= 75 ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                        {{ $ev['final_score'] ?? 0 }}/100
                    </span>
                    <p class="text-[11px] text-slate-500 mt-1">Kuis: {{ $ev['quiz_average'] ?? 0 }}/100</p>
                </td>
                <td class="py-3.5 px-4 align-top max-w-xs">
                    @if(($ev['is_finished'] ?? false) && ($ev['is_eligible'] ?? false))
                        <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 font-bold">
                            Layak Diperpanjang
                        </span>
                    @elseif($ev['is_finished'] ?? false)
                        <span class="inline-block px-2.5 py-1 rounded-full bg-red-100 text-red-800 font-bold">
                            Tidak Layak Diperpanjang
                        </span>
                    @else
                        <span class="inline-block px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 font-bold">
                            Sedang Pelatihan
                        </span>
                    @endif
                    @if(!empty($ev['reasons']))
                        <ul class="mt-1.5 space-y-0.5 text-[11px] text-slate-600 list-disc pl-4">
                            @foreach($ev['reasons'] as $reason)
                                <li>{{ $reason }}</li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td class="py-3.5 px-4 text-right align-top">
                    <a href="{{ asset('storage/' . $emp->cv_path) }}" target="_blank" class="inline-flex items-center border border-slate-300 hover:border-slate-900 text-slate-800 font-bold px-3 py-1 rounded-full transition">
                        CV PDF
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
