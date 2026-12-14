<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Training;
use App\Models\Attendance;
use App\Models\TrainingModule;
use Database\Seeders\TrainingModuleSeeder;

if (! function_exists('pksBuildEvaluation')) {
    function pksBuildEvaluation($user, $application, $modules, $completedIds)
    {
        $totalModules = $modules->count();
        $completedModules = $modules->where('is_completed', true)->count();
        $isGraduated = $totalModules > 0 && $completedModules >= $totalModules;

        $quizAverage = 0;
        if ($completedModules > 0) {
            $scores = $modules->where('is_completed', true)->pluck('quiz_score')->map(fn ($v) => (int) ($v ?? 0));
            $quizAverage = (int) round($scores->avg());
        }

        $startDate = $application
            ? Carbon::parse($application->updated_at ?? $application->created_at)->startOfDay()
            : Carbon::today();
        $today = Carbon::today();

        $attendances = $application
            ? Attendance::where('application_id', $application->id)->get()
            : collect();

        $presentDates = $attendances
            ->filter(fn ($a) => strtolower((string) $a->status) === 'hadir')
            ->pluck('attendance_date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->unique()
            ->values();

        $presentDays = $presentDates->count();
        $elapsedBeforeToday = max(0, min(30, $startDate->diffInDays($today, false)));
        $presentBeforeToday = $presentDates->filter(fn ($d) => $d < $today->toDateString())->count();
        $absentDays = max(0, $elapsedBeforeToday - $presentBeforeToday);

        $attendancePercent = (int) round(($presentDays / 30) * 100);
        $finalScore = (int) round(($attendancePercent * 0.4) + ($quizAverage * 0.6));

        $currentDay = max(1, min(30, $startDate->diffInDays($today, false) + 1));
        $checkedInToday = $presentDates->contains($today->toDateString());
        $cycleFinished = $currentDay >= 30 && $checkedInToday;
        $isFinished = $isGraduated || $cycleFinished || in_array($application->status ?? '', ['graduated', 'failed']);

        $meetsAttendance = $attendancePercent >= 80;
        $meetsQuiz = $quizAverage >= 70;
        $meetsFinal = $finalScore >= 75;
        $meetsModules = $isGraduated;
        $isEligible = $meetsAttendance && $meetsQuiz && $meetsFinal && $meetsModules;

        $reasons = [];
        if ($isEligible) {
            $reasons[] = "Skor akhir {$finalScore}/100 melampaui standar minimal kelayakan (75).";
            $reasons[] = "Kehadiran memenuhi syarat minimal 80% ({$presentDays}/30 hari hadir, {$absentDays} hari tidak hadir).";
            $reasons[] = "Seluruh {$totalModules} modul wajib tuntas dengan rata-rata evaluasi {$quizAverage}/100.";
        } else {
            if (! $meetsAttendance) {
                $reasons[] = "Tingkat kehadiran belum mencapai batas minimal 80% (tercatat {$presentDays}/30 hari hadir, {$absentDays} hari tidak hadir).";
            }
            if (! $meetsModules) {
                $sisa = max(0, $totalModules - $completedModules);
                $reasons[] = "Masih terdapat {$sisa} dari {$totalModules} modul wajib yang belum diselesaikan.";
            }
            if (! $meetsQuiz) {
                $reasons[] = "Rata-rata nilai kuis evaluasi belum mencapai standar minimal 70 (rata-rata {$quizAverage}/100).";
            }
            if (! $meetsFinal) {
                $reasons[] = "Skor akhir gabungan belum mencapai ambang kelayakan 75/100 (skor akhir {$finalScore}/100).";
            }
        }

        return [
            'start_date'         => $startDate->toDateString(),
            'present_days'       => $presentDays,
            'absent_days'        => $absentDays,
            'attendance_percent' => $attendancePercent,
            'quiz_average'       => $quizAverage,
            'final_score'        => $finalScore,
            'is_finished'        => $isFinished,
            'is_eligible'        => $isEligible,
            'status_label'       => $isFinished
                ? ($isEligible ? 'Layak Diperpanjang' : 'Tidak Layak Diperpanjang')
                : 'Sedang Pelatihan',
            'reasons'            => $reasons,
        ];
    }
}

// 1. Login Mobile (Khusus Peserta yang Sudah Di-ACC Admin)
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.',
        ], 401);
    }

    $hasAcceptedApplication = method_exists($user, 'applications')
        ? $user->applications()->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])->exists()
        : false;

    if (! $hasAcceptedApplication && ($user->role ?? null) !== 'karyawan') {
        return response()->json([
            'success' => false,
            'message' => 'Akun Anda belum disetujui (ACC) oleh admin untuk mengikuti pelatihan.',
        ], 403);
    }

    $token = $user->createToken('pks-mobile')->plainTextToken;

    return response()->json([
        'success' => true,
        'token'   => $token,
        'user'    => $user,
        'is_approved_for_training' => true,
    ]);
});

// 2. Protected Routes (Wajib Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::get('/training/modules', function (Request $request) {
        $user = $request->user();

        $application = method_exists($user, 'applications')
            ? $user->applications()
                ->with('jobVacancy')
                ->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])
                ->latest()
                ->first()
            : null;

        if (! $application && ($user->role ?? null) !== 'karyawan') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda belum disetujui (ACC) oleh admin untuk mengikuti pelatihan.',
            ], 403);
        }

        if (TrainingModule::count() === 0) {
            (new TrainingModuleSeeder())->run();
        }

        $division = $application->jobVacancy->division ?? $user->division ?? 'Produksi';
        $position = $application->jobVacancy->title ?? $user->position ?? 'Peserta Pelatihan';
        $nik      = $application->nik ?? $user->nik ?? '-';

        $query = TrainingModule::query();
        if (Schema::hasColumn('training_modules', 'division')) {
            $query->where(function ($q) use ($division) {
                $q->where('division', $division)->orWhereNull('division');
            });
        }
        $rawModules = Schema::hasColumn('training_modules', 'order_number')
            ? $query->orderBy('order_number')->get()
            : $query->orderBy('id')->get();

        $completedIds = [];
        if (method_exists($user, 'trainingProgress')) {
            $completedIds = $user->trainingProgress()
                ->where('is_completed', true)
                ->pluck('quiz_score', 'training_module_id')
                ->toArray();
        }

        $modules = $rawModules->values()->map(function ($mod, $index) use ($completedIds, $division) {
            $isCompleted = array_key_exists($mod->id, $completedIds);
            return [
                'id'             => $mod->id,
                'order_number'   => $mod->order_number ?? ($index + 1),
                'division'       => $mod->division ?? $division,
                'duration'       => $mod->duration ?? '15 Menit',
                'title'          => $mod->title ?? 'Modul Pelatihan K3',
                'summary'        => $mod->summary ?? $mod->description ?? '',
                'content'        => $mod->content ?? $mod->description ?? '',
                'quiz_questions' => is_string($mod->quiz_questions ?? null)
                    ? json_decode($mod->quiz_questions, true)
                    : ($mod->quiz_questions ?? []),
                'is_completed'   => $isCompleted,
                'quiz_score'     => $isCompleted ? $completedIds[$mod->id] : null,
            ];
        });

        $total     = $modules->count();
        $completed = $modules->where('is_completed', true)->count();
        $percent   = $total > 0 ? (int) round(($completed / $total) * 100) : 0;
        $evaluation = pksBuildEvaluation($user, $application, $modules, $completedIds);

        return response()->json([
            'success' => true,
            'profile' => [
                'name'                     => $user->name,
                'email'                    => $user->email,
                'nik'                      => $nik,
                'division'                 => $division,
                'position'                 => $position,
                'is_approved_for_training' => true,
            ],
            'summary' => [
                'total_modules'        => $total,
                'completed_modules'    => $completed,
                'percentage'           => $percent,
                'is_graduated'         => $total > 0 && $completed >= $total,
                'is_training_finished' => $evaluation['is_finished'],
            ],
            'evaluation' => $evaluation,
            'modules'    => $modules,
        ]);
    });

    // Ambil Data Absensi 30 Hari Peserta
    Route::get('/training/attendance', function (Request $request) {
        $user = $request->user();
        $application = $user->applications()
            ->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])
            ->latest()
            ->first();

        if (! $application) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $records = Attendance::where('application_id', $application->id)
            ->orderByDesc('attendance_date')
            ->get()
            ->map(fn ($r) => [
                'date'           => Carbon::parse($r->attendance_date)->toDateString(),
                'check_in_time'  => $r->check_in_time,
                'status'         => $r->status,
                'has_face_photo' => true,
            ]);

        return response()->json([
            'success'    => true,
            'start_date' => Carbon::parse($application->updated_at ?? $application->created_at)->toDateString(),
            'records'    => $records,
        ]);
    });

    // Simpan Absensi Scan Wajah Harian
    Route::post('/training/attendance/check-in', function (Request $request) {
        $user = $request->user();
        $application = $user->applications()
            ->with('jobVacancy')
            ->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])
            ->latest()
            ->first();

        if (! $application) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $division = $application->jobVacancy->division ?? 'Produksi';
        $training = Training::firstOrCreate(
            ['division' => $division],
            [
                'name'       => "Pelatihan 30 Hari Divisi {$division}",
                'start_date' => Carbon::today()->toDateString(),
                'end_date'   => Carbon::today()->addDays(29)->toDateString(),
            ]
        );

        $date = $request->input('attendance_date', Carbon::today()->toDateString());
        $time = $request->input('check_in_time', Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB');

        Attendance::updateOrCreate(
            [
                'application_id'  => $application->id,
                'attendance_date' => $date,
            ],
            [
                'training_id'   => $training->id,
                'check_in_time' => $time,
                'status'        => 'hadir',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Absensi wajah berhasil dicatat.',
        ]);
    });

    // Tandai Modul Selesai & Simpan Skor Kuis
    Route::post('/training/modules/{id}/complete', function (Request $request, $id) {
        $user = $request->user();
        $application = $user->applications()
            ->with('jobVacancy')
            ->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])
            ->latest()
            ->first();

        if (! $application && ($user->role ?? null) !== 'karyawan') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Anda belum disetujui (ACC) oleh admin untuk mengikuti pelatihan.',
            ], 403);
        }

        $score = (int) $request->input('quiz_score', 100);

        if (method_exists($user, 'trainingProgress')) {
            $user->trainingProgress()->updateOrCreate(
                ['training_module_id' => $id],
                [
                    'is_completed' => true,
                    'quiz_score'   => $score,
                    'completed_at' => now(),
                ]
            );
        }

        // Update status akhir lamaran otomatis jika semua modul selesai
        if ($application) {
            $division = $application->jobVacancy->division ?? 'Produksi';
            $totalMods = TrainingModule::where('division', $division)->count();
            $completedIds = $user->trainingProgress()
                ->where('is_completed', true)
                ->pluck('quiz_score', 'training_module_id')
                ->toArray();

            if ($totalMods > 0 && count($completedIds) >= $totalMods) {
                $mods = TrainingModule::where('division', $division)->get()->map(fn ($m) => [
                    'is_completed' => array_key_exists($m->id, $completedIds),
                    'quiz_score'   => $completedIds[$m->id] ?? 0,
                ]);
                $eval = pksBuildEvaluation($user, $application, $mods, $completedIds);
                $application->update([
                    'status' => $eval['is_eligible'] ? 'graduated' : 'failed',
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Progres modul berhasil disimpan.',
        ]);
    });

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['success' => true, 'message' => 'Logged out']);
    });
});
