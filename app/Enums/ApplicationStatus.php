<?php

namespace App\Enums;

enum ApplicationStatus: string
{
	case Saved = 'saved';
	case Applied = 'applied';
	case Interview = 'interview';
	case Offer = 'offer';
	case Rejected = 'rejected';

	/**
	 * German display label.
	 *
	 * @return string
	 */
	public function label(): string
	{
		return match ($this) {
			self::Saved => 'Gemerkt',
			self::Applied => 'Beworben',
			self::Interview => 'Gespräch',
			self::Offer => 'Angebot',
			self::Rejected => 'Absage',
		};
	}

	/**
	 * Checks whether the process is finished.
	 *
	 * @return bool
	 */
	public function isClosed(): bool
	{
		return $this == self::Offer || $this == self::Rejected;
	}

	/**
	 * All statuses as select options.
	 *
	 * @return array<string, string>
	 */
	public static function options(): array
	{
		$options = [];

		foreach (self::cases() as $status) {
			$options[$status->value] = $status->label();
		}

		return $options;
	}
}
