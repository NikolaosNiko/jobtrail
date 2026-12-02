<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
	/** @use HasFactory<UserFactory> */
	use HasApiTokens, HasFactory, Notifiable;

	public static array $fields = [
		'id' => 'id',
		'name' => 'name',
		'email' => 'email',
		'password' => 'password',
		'emailVerifiedAt' => 'email_verified_at',
	];

	/**
	 * Attribute casts.
	 *
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			self::$fields['emailVerifiedAt'] => 'datetime',
			self::$fields['password'] => 'hashed',
		];
	}

	// Custom Functions

	// Relations

	// Scopes

	/**
	 * Filters by email address.
	 *
	 * @param Builder $query
	 * @param string $email
	 * @return Builder
	 */
	public function scopeWhereEmail(Builder $query, string $email): Builder
	{
		return $query->where(self::$fields['email'], $email);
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
	 * Returns the name.
	 *
	 * @return string|null
	 */
	public function getName(): ?string
	{
		return $this->getAttribute(self::$fields['name']);
	}

	/**
	 * Sets the name.
	 *
	 * @param string $name
	 * @return void
	 */
	public function setName(string $name): void
	{
		$this->setAttribute(self::$fields['name'], $name);
	}

	/**
	 * Returns the email address.
	 *
	 * @return string|null
	 */
	public function getEmail(): ?string
	{
		return $this->getAttribute(self::$fields['email']);
	}

	/**
	 * Sets the email address.
	 *
	 * @param string $email
	 * @return void
	 */
	public function setEmail(string $email): void
	{
		$this->setAttribute(self::$fields['email'], $email);
	}

	/**
	 * Sets the password.
	 *
	 * @param string $password
	 * @return void
	 */
	public function setPassword(string $password): void
	{
		$this->setAttribute(self::$fields['password'], $password);
	}
}
