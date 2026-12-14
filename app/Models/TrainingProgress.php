<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TrainingProgress extends Model
{
    protected $table = 'training_progress';

    protected $fillable = [
        'user_id',
        'training_module_id',
        'is_completed',
        'quiz_score',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public static function evaluateEmployee($user, $application): array
    {
        $division = $application->jobVacancy->division ?? ($user->division ?? 'Produksi');

        $moduleQuery = TrainingModule::query();
        if (Schema::hasColumn('training_modules', 'division')) {
            $moduleQuery->where(function ($q) use ($division) {
                $q->where('division', $division)->orWhereNull('division');
            });
        }
        $moduleIds = $moduleQuery->pluck('id')->toArray();
        $totalModules = count($moduleIds);

        $completedMap = [];
        if ($user && Schema::hasTable('training_progress')) {
            $completedMap = self::where('user_id', $user->id)
                ->where('is_completed', true)
                ->when(! empty($moduleIds), fn ($q) => $q->whereIn('training_module_id', $moduleIds))
                ->pluck('quiz_score', 'training_module_id')
                ->toArray();
        }

        $completedModules = count($completedMap);
        $quizAverage = $completedModules > 0
            ? (int) round(array_sum(array_map('intval', $completedMap)) / $completedModules)
            : 0;

        $startDate = $application
            ? Carbon::parse($application->updated_at ?? $application->created_at)->startOfDay()
            : Carbon::today();
        $today = Carbon::today();

        $presentDates = collect();
        if ($application && Schema::hasTable('attendances')) {
            try {
                $presentDates = Attendance::where('application_id', $application->id)
                    ->where('status', 'hadir')
                    ->pluck('attendance_date')
                    ->map(fn ($d) => Carbon::parse($d)->toDateString())
                    ->unique()
                    ->values();
            } catch (\Throwable $e) {
                $presentDates = collect();
            }
        }

        $presentDays = $presentDates->count();
        $elapsedBeforeToday = max(0, min(30, $startDate->diffInDays($today, false)));
        $presentBeforeToday = $presentDates->filter(fn ($d) => $d < $today->toDateString())->count();
        $absentDays = max(0, $elapsedBeforeToday - $presentBeforeToday);

        $attendancePercent = (int) round(($presentDays / 30) * 100);
        $finalScore = (int) round(($attendancePercent * 0.4) + ($quizAverage * 0.6));

        $currentDay = max(1, min(30, $startDate->diffInDays($today, false) + 1));
        $checkedInToday = $presentDates->contains($today->toDateString());
        $isGraduated = $totalModules > 0 && $completedModules >= $totalModules;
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
