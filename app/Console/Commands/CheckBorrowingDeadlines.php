<?php

namespace App\Console\Commands;

use App\Models\Request\Request as SmartRequest;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Scheduled Artisan command that checks active borrowing requests (st, rent)
 * at deadline milestones (D-3, D-1, D-0, D+1, D+3, D+7) and dispatches reminders.
 */
class CheckBorrowingDeadlines extends Command
{
    /**
     * Milestone offsets in days remaining relative to end_date.
     */
    private const MILESTONES = [3, 1, 0, -1, -3, -7];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'borrowings:check-deadlines {--dry-run : Simulate execution without sending notifications}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check active borrowing requests (ST/Rent) at deadline milestones and notify borrowers & admins';

    /**
     * Execute the console command.
     */
    public function handle(NotificationService $notificationService): int
    {
        $isDryRun = (bool) $this->option('dry-run');
        $today = Carbon::now()->startOfDay();

        $this->info("Checking borrowing deadlines for {$today->format('Y-m-d')}..." . ($isDryRun ? ' [DRY RUN]' : ''));

        // Build exact [startOfDay, endOfDay] windows for each milestone to filter in SQL
        $dateWindows = [];
        foreach (self::MILESTONES as $offset) {
            $targetDay = $today->copy()->addDays($offset);
            $dateWindows[] = [
                $targetDay->copy()->startOfDay(),
                $targetDay->copy()->endOfDay(),
            ];
        }

        // Pre-cache admin role users once for the entire run
        $cachedRoleUsers = $isDryRun ? [] : [
            'admin_cfs' => User::getUsersByRole('admin_cfs'),
            'admin_ict' => User::getUsersByRole('admin_ict'),
        ];

        // Build today's already-notified set once (or per run) to guarantee idempotency with zero N+1 queries
        $alreadyNotified = $this->loadTodayNotifiedSet($today);

        $notifiedCount = 0;
        $skippedDuplicateCount = 0;

        SmartRequest::with([
            'user:id,employee_name,employee_id,email,orgchart_id',
            'department:id,org_name',
            'project:id_project,no_project,project_name',
            'statusLogs:id,request_id,note',
            'items:id,request_id,model_id,type_id,start_date,end_date',
            'items.model:id,brand_id,name,specification',
            'items.model.brand:id,name',
            'items.type:id,name',
            'items.fulfillments:id,request_item_id,asset_id',
            'items.fulfillments.asset:id,lot_id,number,borrowing_type,status,comp_specification',
            'items.fulfillments.asset.lot:id,organizer_id',
            'items.fulfillments.asset.lot.organizer:id,name',
        ])
            ->where('status', 'borrow')
            ->whereHas('items', function ($query) use ($dateWindows) {
                $query->whereNotNull('end_date')
                    ->where(function ($dateQuery) use ($dateWindows) {
                        foreach ($dateWindows as [$start, $end]) {
                            $dateQuery->orWhereBetween('end_date', [$start, $end]);
                        }
                    });
            })
            ->chunkById(100, function ($requests) use (
                $today,
                $isDryRun,
                $notificationService,
                $cachedRoleUsers,
                &$alreadyNotified,
                &$notifiedCount,
                &$skippedDuplicateCount
            ) {
                foreach ($requests as $request) {
                    if (!in_array($request->specific_type_key, ['st', 'rent'], true)) {
                        continue;
                    }

                    $endDate = $request->end_date;
                    if (!$endDate) {
                        continue;
                    }

                    $dueDay = Carbon::parse($endDate)->startOfDay();
                    $daysRemaining = (int) $today->diffInDays($dueDay, false);

                    if (!in_array($daysRemaining, self::MILESTONES, true)) {
                        continue;
                    }

                    $dedupKey = "{$request->id}:{$daysRemaining}";
                    if (isset($alreadyNotified[$dedupKey])) {
                        $skippedDuplicateCount++;
                        continue;
                    }

                    $label = $daysRemaining > 0
                        ? "D-{$daysRemaining}"
                        : ($daysRemaining === 0 ? 'D-0' : 'D+' . abs($daysRemaining));

                    $this->line("[{$label}] {$request->request_number} ({$request->specific_type_key}) due {$dueDay->format('Y-m-d')}");

                    if (!$isDryRun) {
                        $notificationService->notifyBorrowingDeadline($request, $daysRemaining, $cachedRoleUsers);
                        $alreadyNotified[$dedupKey] = true;
                    }

                    $notifiedCount++;
                }
            });

        $this->info("Completed borrowing deadline check: {$notifiedCount} request(s) notified, {$skippedDuplicateCount} duplicate(s) skipped.");

        return Command::SUCCESS;
    }

    /**
     * Load a lookup map of "request_id:days_remaining" already notified today.
     *
     * @return array<string, bool>
     */
    private function loadTodayNotifiedSet(Carbon $today): array
    {
        $rows = DB::table('notifications')
            ->whereBetween('created_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])
            ->where('type', \App\Notifications\AppNotification::class)
            ->pluck('data');

        $set = [];
        foreach ($rows as $raw) {
            $data = is_string($raw) ? json_decode($raw, true) : (array) $raw;
            if (!is_array($data)) {
                continue;
            }
            $extra = $data['extra'] ?? $data;
            if (isset($extra['request_id'], $extra['days_remaining'])) {
                $set["{$extra['request_id']}:{$extra['days_remaining']}"] = true;
            }
        }

        return $set;
    }
}
