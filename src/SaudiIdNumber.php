<?php

namespace Naif\SaudiIdNumber;

use Illuminate\Support\Arr;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;
use Naif\SaudiIdNumber\Rules\ValidSaudiIdNumber;

class SaudiIdNumber extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'saudi_id_number';

    /**
     * Get the validation rules for this field.
     *
     * The Saudi ID / Iqama check is always added on the server, on top of the rules
     * given to ->rules(), ->creationRules() or ->updateRules(), so the browser-side
     * check cannot be bypassed. Empty values are only rejected when the field is "required".
     */
    public function getRules(NovaRequest $request): array
    {
        $rules = parent::getRules($request);

        foreach ($rules as $attribute => $attributeRules) {
            $rules[$attribute] = array_merge(
                static::normalizeRules($attributeRules),
                [new ValidSaudiIdNumber],
            );
        }

        return $rules;
    }

    /**
     * Turn the rules given for one attribute into an array of rules.
     *
     * A "required|max:10" string is split on "|", the same way Laravel's validator splits it.
     */
    protected static function normalizeRules(mixed $rules): array
    {
        return is_string($rules) ? explode('|', $rules) : Arr::wrap($rules);
    }
}
