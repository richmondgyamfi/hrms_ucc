<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Console\Command;

/**
 * Reports the org data gaps that stop applications being routed, so HR can close them.
 */
class OrgUnlinkedStaff extends Command
{
    protected $signature = 'org:unlinked-staff {--active : Only staff whose status is Active}';

    protected $description = 'List staff with no department, and units with no head, both of which break approval routing';

    public function handle(): int
    {
        $staff = Staff::query()
            ->whereNull('department_id')
            ->when($this->option('active'), fn ($query) => $query->where('status', 'Active'))
            ->orderBy('fname')
            ->get();

        $this->info('Staff with no unit — these cannot submit any request for approval:');

        if ($staff->isEmpty()) {
            $this->line('  None.');
        } else {
            $this->table(
                ['Staff No', 'Name', 'Legacy department text', 'Status'],
                $staff->map(fn (Staff $s) => [$s->staff_no, $s->full_name, $s->department ?? '—', $s->status])->all(),
            );
        }

        $headless = Department::query()->whereNull('head_staff_id')->orderBy('level')->orderBy('name')->get();

        $this->newLine();
        $this->info('Units with no head — these are skipped, so requests escalate past them:');

        if ($headless->isEmpty()) {
            $this->line('  None.');

            return self::SUCCESS;
        }

        $this->table(
            ['Unit', 'Type', 'Expected head'],
            $headless->map(fn (Department $d) => [$d->name, $d->typeLabel(), $d->headTitle()])->all(),
        );

        return self::SUCCESS;
    }
}
