<?php

namespace App\Models\Concerns;

use App\Support\Translations;
use Spatie\Translatable\HasTranslations as BaseHasTranslations;

trait HasTranslatable
{
    use BaseHasTranslations;

    public function setAttribute($key, $value)
    {
        if (! $this->isTranslatableAttribute($key)) {
            return parent::setAttribute($key, $value);
        }

        if (is_array($value) && Translations::isTranslationsMap($value)) {
            return $this->setTranslations($key, $value);
        }

        return $this->setTranslation($key, $this->getLocale(), $value);
    }
}
