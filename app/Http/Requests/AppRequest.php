<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppRequest extends FormRequest
{
    /**
     * Minimum allowed value for the `perPage` query parameter.
     */
    public int $minPerPage = 1 {
        set {
            $this->minPerPage = $value;
        }
    }

    /**
     * Maximum allowed value for the `perPage` query parameter.
     */
    public int $maxPerPage = 1_000 {
        set {
            $this->maxPerPage = $value;
        }
    }

    /**
     * Default value for the `perPage` query parameter.
     */
    public int $defaultPerPage = 100 {
        set {
            $this->defaultPerPage = $value;
        }
    }

    /**
     * Return the validated `perPage` value, clamped to the allowed range.
     */
    public function perPage(): int
    {
        return clamp($this->integer('perPage', $this->defaultPerPage), $this->minPerPage, $this->maxPerPage);
    }

    /**
     * Get the validation rules for this form request.
     *
     * @return non-empty-array<array-key, mixed>
     */
    protected function validationRules(): array
    {
        return array_merge(
            ['perPage' => ['sometimes', 'required', 'int', 'min:' . $this->minPerPage, 'max:' . $this->maxPerPage]],
            parent::validationRules(),
        );
    }
}
