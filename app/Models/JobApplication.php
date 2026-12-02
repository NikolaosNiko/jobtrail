<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JobApplication extends Model
{
	use HasFactory;

	public static array $fields = [
		'id' => 'id',
		'companyName' => 'company',
		'jobTitle' => 'position',
		'jobUrl' => 'url',
		'location' => 'location',
		'isRemote' => 'remote',
		'salaryMin' => 'salary_min',
		'salaryMax' => 'salary_max',
		'status' => 'status',
		'appliedAt' => 'applied_at',
		'remindedAt' => 'reminded_at',
		'notes' => 'notes',
		'createdAt' => 'created_at',
	];

	/**
	 * Attribute casts.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			self::$fields['status'] => ApplicationStatus::class,
			self::$fields['isRemote'] => 'boolean',
			self::$fields['appliedAt'] => 'date',
			self::$fields['remindedAt'] => 'datetime',
		];
	}

	// Custom Functions

	/**
	 * Moves the application to a status.
	 *
	 * @param ApplicationStatus $status
	 * @return void
	 */
	public function moveTo(ApplicationStatus $status): void
	{
		$this->setStatus($status);
		$this->fillMissingAppliedAt();
		$this->save();
	}

	/**
	 * Sets a missing applied date.
	 *
	 * @return void
	 */
	public function fillMissingAppliedAt(): void
	{
		if ($this->getStatus() == ApplicationStatus::Applied && $this->getAppliedAt() == null) {
			$this->setAppliedAt(Carbon::now());
		}
	}

	/**
	 * Marks the application as reminded.
	 *
	 * @return void
	 */
	public function markReminded(): void
	{
		$this->setRemindedAt(Carbon::now());
		$this->save();
	}

	// Relations

	// Scopes

	/**
	 * Newest applications first.
	 *
	 * @param Builder $query
	 * @return Builder
	 */
	public function scopeNewestFirst(Builder $query): Builder
	{
		return $query->orderByDesc(self::$fields['createdAt']);
	}

	/**
	 * Applications that need a follow-up.
	 *
	 * @param Builder $query
	 * @param int $days
	 * @return Builder
	 */
	public function scopeFollowUpDue(Builder $query, int $days = 14): Builder
	{
		return $query->where(self::$fields['status'], ApplicationStatus::Applied)
			->whereDate(self::$fields['appliedAt'], '<=', Carbon::now()->subDays($days))
			->whereNull(self::$fields['remindedAt']);
	}

	/**
	 * Filters by job URL.
	 *
	 * @param Builder $query
	 * @param string $job_url
	 * @return Builder
	 */
	public function scopeWhereJobUrl(Builder $query, string $job_url): Builder
	{
		return $query->where(self::$fields['jobUrl'], $job_url);
	}

	// Get and Set

	/**
	 * Returns the ID.
	 *
	 * @return int|null
	 */
	public function getId(): ?int
	{
		return $this->getAttribute(self::$fields['id']);
	}

	/**
	 * Returns the company name.
	 *
	 * @return string|null
	 */
	public function getCompanyName(): ?string
	{
		return $this->getAttribute(self::$fields['companyName']);
	}

	/**
	 * Sets the company name.
	 *
	 * @param string $company_name
	 * @return void
	 */
	public function setCompanyName(string $company_name): void
	{
		$this->setAttribute(self::$fields['companyName'], $company_name);
	}

	/**
	 * Returns the job title.
	 *
	 * @return string|null
	 */
	public function getJobTitle(): ?string
	{
		return $this->getAttribute(self::$fields['jobTitle']);
	}

	/**
	 * Sets the job title.
	 *
	 * @param string $job_title
	 * @return void
	 */
	public function setJobTitle(string $job_title): void
	{
		$this->setAttribute(self::$fields['jobTitle'], $job_title);
	}

	/**
	 * Returns the job URL.
	 *
	 * @return string|null
	 */
	public function getJobUrl(): ?string
	{
		return $this->getAttribute(self::$fields['jobUrl']);
	}

	/**
	 * Sets the job URL.
	 *
	 * @param string|null $job_url
	 * @return void
	 */
	public function setJobUrl(?string $job_url): void
	{
		$this->setAttribute(self::$fields['jobUrl'], $job_url);
	}

	/**
	 * Returns the location.
	 *
	 * @return string|null
	 */
	public function getLocation(): ?string
	{
		return $this->getAttribute(self::$fields['location']);
	}

	/**
	 * Sets the location.
	 *
	 * @param string|null $location
	 * @return void
	 */
	public function setLocation(?string $location): void
	{
		$this->setAttribute(self::$fields['location'], $location);
	}

	/**
	 * Returns whether remote work is possible.
	 *
	 * @return bool
	 */
	public function getIsRemote(): bool
	{
		return (bool) $this->getAttribute(self::$fields['isRemote']);
	}

	/**
	 * Sets the remote option.
	 *
	 * @param bool $is_remote
	 * @return void
	 */
	public function setIsRemote(bool $is_remote): void
	{
		$this->setAttribute(self::$fields['isRemote'], $is_remote);
	}

	/**
	 * Returns the minimum salary.
	 *
	 * @return int|null
	 */
	public function getSalaryMin(): ?int
	{
		return $this->getAttribute(self::$fields['salaryMin']);
	}

	/**
	 * Sets the minimum salary.
	 *
	 * @param int|null $salary_min
	 * @return void
	 */
	public function setSalaryMin(?int $salary_min): void
	{
		$this->setAttribute(self::$fields['salaryMin'], $salary_min);
	}

	/**
	 * Returns the maximum salary.
	 *
	 * @return int|null
	 */
	public function getSalaryMax(): ?int
	{
		return $this->getAttribute(self::$fields['salaryMax']);
	}

	/**
	 * Sets the maximum salary.
	 *
	 * @param int|null $salary_max
	 * @return void
	 */
	public function setSalaryMax(?int $salary_max): void
	{
		$this->setAttribute(self::$fields['salaryMax'], $salary_max);
	}

	/**
	 * Returns the status.
	 *
	 * @return ApplicationStatus|null
	 */
	public function getStatus(): ?ApplicationStatus
	{
		return $this->getAttribute(self::$fields['status']);
	}

	/**
	 * Sets the status.
	 *
	 * @param ApplicationStatus $status
	 * @return void
	 */
	public function setStatus(ApplicationStatus $status): void
	{
		$this->setAttribute(self::$fields['status'], $status);
	}

	/**
	 * Returns the applied date.
	 *
	 * @return Carbon|null
	 */
	public function getAppliedAt(): ?Carbon
	{
		return $this->getAttribute(self::$fields['appliedAt']);
	}

	/**
	 * Sets the applied date.
	 *
	 * @param Carbon|string|null $applied_at
	 * @return void
	 */
	public function setAppliedAt(Carbon|string|null $applied_at): void
	{
		$this->setAttribute(self::$fields['appliedAt'], $applied_at);
	}

	/**
	 * Returns the reminded date.
	 *
	 * @return Carbon|null
	 */
	public function getRemindedAt(): ?Carbon
	{
		return $this->getAttribute(self::$fields['remindedAt']);
	}

	/**
	 * Sets the reminded date.
	 *
	 * @param Carbon|null $reminded_at
	 * @return void
	 */
	public function setRemindedAt(?Carbon $reminded_at): void
	{
		$this->setAttribute(self::$fields['remindedAt'], $reminded_at);
	}

	/**
	 * Returns the notes.
	 *
	 * @return string|null
	 */
	public function getNotes(): ?string
	{
		return $this->getAttribute(self::$fields['notes']);
	}

	/**
	 * Sets the notes.
	 *
	 * @param string|null $notes
	 * @return void
	 */
	public function setNotes(?string $notes): void
	{
		$this->setAttribute(self::$fields['notes'], $notes);
	}

	/**
	 * Returns the creation date.
	 *
	 * @return Carbon|null
	 */
	public function getCreatedAt(): ?Carbon
	{
		return $this->getAttribute(self::$fields['createdAt']);
	}
}
