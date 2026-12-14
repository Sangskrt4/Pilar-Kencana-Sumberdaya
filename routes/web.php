<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\JobVacancy;
use App\Models\Application;
use App\Models\Attendance;
use App\Models\TrainingModule;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\JobVacancyController;
use App\Http\Controllers\Admin\HrdApplicationController;
use Illuminate\Support\Facades\Auth;

if (! function_exists('pksWebEvaluateEmployee')) {
    function pksWebEvaluateEmployee($app)
    {
        $user = $app->user;
        $division = $app->jobVacancy->division ?? 'Produksi';
        $totalModules = TrainingModule::where('division', $division)->count();

        $completedMap = ($user && method_exists($user, 'trainingProgress'))
            ? $user->trainingProgress()->where('is_completed', true)->pluck('quiz_score', 'training_module_id')->toArray()
            : [];

        $completedModules = count($completedMap);
        $quizAverage = $completedModules > 0 ? (int) round(array_sum($completedMap) / $completedModules) : 0;

        $startDate = Carbon::parse($app->updated_at ?? $app->created_at)->startOfDay();
        $today = Carbon::today();

        $presentDates = Attendance::where('application_id', $app->id)
            ->where('status', 'hadir')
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
        $isGraduated = $totalModules > 0 && $completedModules >= $totalModules;
        $isFinished = $isGraduated || in_array($app->status, ['graduated', 'failed']);

        $isEligible = $attendancePercent >= 80 && $quizAverage >= 70 && $finalScore >= 75 && $isGraduated;

        $reasons = [];
        if ($isEligible) {
            $reasons[] = "Skor akhir {$finalScore}/100 memenuhi standar kelayakan perpanjangan kontrak.";
        } else {
            if ($attendancePercent < 80) {
                $reasons[] = "Kehadiran kurang dari 80% ({$presentDays}/30 hari hadir, {$absentDays} tidak hadir).";
            }
            if (! $isGraduated) {
                $reasons[] = "Modul wajib belum tuntas ({$completedModules}/{$totalModules}).";
            }
            if ($quizAverage < 70) {
                $reasons[] = "Rata-rata nilai kuis di bawah 70 ({$quizAverage}/100).";
            }
            if ($finalScore < 75) {
                $reasons[] = "Skor akhir gabungan di bawah 75 ({$finalScore}/100).";
            }
        }

        return [
            'present_days'       => $presentDays,
            'absent_days'        => $absentDays,
            'attendance_percent' => $attendancePercent,
            'completed_modules'  => $completedModules,
            'total_modules'      => $totalModules,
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

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::match(['get', 'post'], '/keluar', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('landing');
})->name('keluar.aman');

Route::get('/karir', function () {
    $vacancies = JobVacancy::orderBy('id')->get()->unique('title');
    return view('karir', compact('vacancies'));
})->name('karir');

Route::get('/lamar/{id}', function ($id) {
    $job = JobVacancy::findOrFail($id);
    return view('lamar', compact('job'));
})->middleware('auth')->name('lamar');

Route::post('/lamar/{id}', [ApplicationController::class, 'store'])->middleware('auth')->name('lamar.store');

// DASHBOARD USER / KARYAWAN BARU
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'hrd') {
        return redirect()->route('hrd.dashboard');
    }

    $applications = Application::with(['jobVacancy', 'logs' => function ($q) {
        $q->latest();
    }])->where('user_id', Auth::id())->latest()->get();

    $acceptedApp = $applications->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])->first();
    $trainingEval = $acceptedApp ? pksWebEvaluateEmployee($acceptedApp) : null;

    return view('dashboard', compact('applications', 'acceptedApp', 'trainingEval'));
})->middleware(['auth'])->name('dashboard');

// GRUP ROUTE HRD
Route::middleware(['auth'])->prefix('hrd')->name('hrd.')->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->role !== 'hrd') abort(403, 'Akses ditolak.');

        $statusFilter = request('filter');

        $query = Application::with(['user', 'jobVacancy', 'logs' => function ($q) {
            $q->latest();
        }])->latest();

        if ($statusFilter && $statusFilter !== 'all') {
            if ($statusFilter === 'accepted') {
                $query->whereIn('status', ['accepted', 'training', 'graduated', 'failed']);
            } elseif ($statusFilter === 'process') {
                $query->whereIn('status', ['submitted', 'screening', 'interview']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        $applications = $query->get();

        $stats = [
            'total'     => Application::count(),
            'submitted' => Application::where('status', 'submitted')->count(),
            'screening' => Application::where('status', 'screening')->count(),
            'interview' => Application::where('status', 'interview')->count(),
            'accepted'  => Application::whereIn('status', ['accepted', 'training', 'graduated', 'failed'])->count(),
            'rejected'  => Application::where('status', 'rejected')->count(),
        ];

        $acceptedEmployees = Application::with('user', 'jobVacancy')
            ->whereIn('status', ['accepted', 'training', 'graduated', 'failed'])
            ->latest()
            ->get()
            ->map(function ($emp) {
                $emp->training_eval = pksWebEvaluateEmployee($emp);
                return $emp;
            });

        return view('hrd.dashboard', compact('applications', 'stats', 'acceptedEmployees', 'statusFilter'));
    })->name('dashboard');

    Route::patch('/applications/{id}/status', [HrdApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::resource('vacancies', JobVacancyController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
