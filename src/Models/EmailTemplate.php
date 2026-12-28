<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Models;

use A21ns1g4ts\FilamentEmailTemplate\Services\HtmlBeautifierService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $layout_id
 * @property string $type
 * @property string $category
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $subject
 * @property string|null $preview_text
 * @property string|null $event_key
 * @property string $status
 * @property bool $is_active
 * @property bool $is_system
 * @property bool $is_default
 * @property string $scope
 * @property string|null $tenant_id
 * @property string|null $app_type
 * @property string|null $app_id
 * @property int $sent_count
 * @property array<string, mixed>|null $design
 * @property string|null $html
 * @property array<string, mixed>|null $metadata
 * @property Carbon|null $last_tested_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class EmailTemplate extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'layout_id',
        'type',
        'category',
        'name',
        'slug',
        'description',
        'subject',
        'preview_text',
        'event_key',
        'status',
        'is_active',
        'is_system',
        'is_default',
        'scope',
        'tenant_id',
        'app_type',
        'app_id',
        'sent_count',
        'design',
        'html',
        'metadata',
        'last_tested_at',
    ];

    /** @var array<string, mixed> */
    protected $attributes = [
        'type' => 'template',
        'category' => 'system',
        'status' => 'published',
        'is_active' => true,
        'is_system' => false,
        'is_default' => false,
        'sent_count' => 0,
    ];

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function __construct(array $attributes = [])
    {
        if (config('filament-email-template.use_scope_columns', true) && ! array_key_exists('scope', $attributes)) {
            $this->attributes['scope'] = 'system';
        }

        parent::__construct($attributes);
    }

    public function getTable(): string
    {
        return (string) config('filament-email-template.table_name', 'email_templates');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_system' => 'boolean',
            'is_default' => 'boolean',
            'sent_count' => 'integer',
            'design' => 'array',
            'metadata' => 'array',
            'last_tested_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<static, $this>
     */
    public function layout(): BelongsTo
    {
        /** @var BelongsTo<static, $this> $relation */
        $relation = $this->belongsTo(static::class, 'layout_id');

        return $relation;
    }

    /**
     * @return HasMany<static, $this>
     */
    public function templates(): HasMany
    {
        /** @var HasMany<static, $this> $relation */
        $relation = $this->hasMany(static::class, 'layout_id');

        return $relation;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('status', 'published');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeSystemOnly(Builder $query): Builder
    {
        return $query->where('is_system', true)->where('scope', 'system');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForEvent(Builder $query, string $eventKey): Builder
    {
        return $query->where('event_key', $eventKey);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForScope(
        Builder $query,
        string $scope,
        mixed $tenantId = null,
        ?string $appType = null,
        mixed $appId = null,
    ): Builder {
        return $query
            ->where('scope', $scope)
            ->where('tenant_id', $tenantId !== null ? (string) $tenantId : null)
            ->where('app_type', $appType)
            ->where('app_id', $appId !== null ? (string) $appId : null);
    }

    public function hasDesign(): bool
    {
        return is_array($this->design) && $this->design !== [];
    }

    /**
     * @return Attribute<string|null, string|null>
     */
    protected function html(): Attribute
    {
        return Attribute::make(
            set: function (?string $value): ?string {
                if ($value === null || $value === '' || ! config('filament-email-template.minify_html', true)) {
                    return $value;
                }

                return app(HtmlBeautifierService::class)->minify($value);
            },
        );
    }
}
