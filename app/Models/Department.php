<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A node in the university org tree.
 *
 * Academic branch:     College   -> Faculty     -> Department
 * Non-academic branch: Registry  -> Directorate -> Department
 *
 * Every node may have a head; the node's type determines what that head is called and
 * therefore which approval stage they satisfy (see HEAD_ROLES).
 */
class Department extends Model
{
    /** @use HasFactory<\Database\Factories\DepartmentFactory> */
    use HasFactory;

    public const TYPE_COLLEGE = 'college';

    public const TYPE_FACULTY = 'faculty';

    public const TYPE_DIRECTORATE = 'directorate';

    public const TYPE_REGISTRY = 'registry';

    public const TYPE_DEPARTMENT = 'department';

    public const BRANCH_ACADEMIC = 'academic';

    public const BRANCH_NON_ACADEMIC = 'non_academic';

    /**
     * The approval stage satisfied by the head of each node type.
     *
     * @var array<string, string>
     */
    public const HEAD_ROLES = [
        self::TYPE_DEPARTMENT => 'hod',
        self::TYPE_FACULTY => 'dean',
        self::TYPE_COLLEGE => 'provost',
        self::TYPE_DIRECTORATE => 'director',
        self::TYPE_REGISTRY => 'registrar',
    ];

    /**
     * The numeric tier each node type sits on, top-down.
     *
     * @var array<string, int>
     */
    public const TYPE_LEVELS = [
        self::TYPE_COLLEGE => 1,
        self::TYPE_REGISTRY => 1,
        self::TYPE_FACULTY => 2,
        self::TYPE_DIRECTORATE => 2,
        self::TYPE_DEPARTMENT => 3,
    ];

    /**
     * Which node types may legally parent each type.
     *
     * @var array<string, array<int, string>>
     */
    public const ALLOWED_PARENT_TYPES = [
        self::TYPE_COLLEGE => [],
        self::TYPE_REGISTRY => [],
        self::TYPE_FACULTY => [self::TYPE_COLLEGE],
        self::TYPE_DIRECTORATE => [self::TYPE_REGISTRY],
        self::TYPE_DEPARTMENT => [self::TYPE_FACULTY, self::TYPE_DIRECTORATE],
    ];

    protected $fillable = [
        'name',
        'short_name',
        'type',
        'level',
        'parent_id',
        'head_staff_id',
    ];

    protected static function booted(): void
    {
        static::saving(function (Department $department) {
            $department->level = self::TYPE_LEVELS[$department->type] ?? $department->level;
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'head_staff_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    /**
     * The approval stage this node's head satisfies (hod, dean, provost, director, registrar).
     */
    public function headRole(): ?string
    {
        return self::HEAD_ROLES[$this->type] ?? null;
    }

    /**
     * This node plus every ancestor, leaf-first. Guards against a cyclic parent_id.
     *
     * @return array<int, Department>
     */
    public function ancestryChain(): array
    {
        $chain = [];
        $seen = [];
        $node = $this;

        while ($node !== null && ! isset($seen[$node->id])) {
            $seen[$node->id] = true;
            $chain[] = $node;
            $node = $node->parent;
        }

        return $chain;
    }

    /**
     * Whether this node sits in the academic branch, decided by the root of its tree.
     * Falls back to the node's own type for an orphaned mid-tier node.
     */
    public function branch(): string
    {
        $chain = $this->ancestryChain();
        $root = end($chain);

        return match ($root->type) {
            self::TYPE_COLLEGE, self::TYPE_FACULTY => self::BRANCH_ACADEMIC,
            self::TYPE_REGISTRY, self::TYPE_DIRECTORATE => self::BRANCH_NON_ACADEMIC,
            default => self::BRANCH_ACADEMIC,
        };
    }

    public function isAcademicBranch(): bool
    {
        return $this->branch() === self::BRANCH_ACADEMIC;
    }

    /**
     * Sibling nodes of the same type under the same parent — the pool a head's own
     * application is routed to, since nobody approves their own request.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Department>
     */
    public function peers(): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->where('type', $this->type)
            ->where('parent_id', $this->parent_id)
            ->whereKeyNot($this->getKey())
            ->whereNotNull('head_staff_id')
            ->get();
    }

    public function typeLabel(): string
    {
        return ucfirst($this->type);
    }

    /**
     * The head's title for this node type, e.g. "Head of Department", "Dean".
     */
    public function headTitle(): string
    {
        return match ($this->type) {
            self::TYPE_DEPARTMENT => 'Head of Department',
            self::TYPE_FACULTY => 'Dean',
            self::TYPE_COLLEGE => 'Provost',
            self::TYPE_DIRECTORATE => 'Director',
            self::TYPE_REGISTRY => 'Registrar',
            default => 'Head',
        };
    }
}
