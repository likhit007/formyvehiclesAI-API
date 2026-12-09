<?php

namespace App\Rules;

use App\Services\GeminiTitleRelevanceService;
use App\Services\ServiceTitleValidator;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class ValidServiceTitle implements ValidationRule
{
    public function __construct(
        private readonly ?string $categorySlug = null,
    ) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The service title must be a valid string.');

            return;
        }

        $result = ServiceTitleValidator::validateServiceTitle($value, $this->categorySlug);

        if (! $result['valid']) {
            $fail($result['reason'] ?? 'The service title is not valid.');

            return;
        }

        $aiResult = app(GeminiTitleRelevanceService::class)->checkRelevance($value, $this->categorySlug);

        if (! $aiResult['is_vehicle_related']) {
            $fail($aiResult['reason'] ?? 'This title does not appear to be related to a vehicle or vehicle maintenance.');
        }
    }
}
