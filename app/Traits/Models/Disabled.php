<?php

namespace App\Traits\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

trait Disabled
{
    /**
     * Marca el modelo como deshabilitado.
     *
     * @return bool
     */
    public function disable(): bool
    {
        $this->disabled_at = Carbon::now();
        return $this->save();
    }

    /**
     * Marca el modelo como habilitado.
     *
     * @return bool
     */
    public function enable(): bool
    {
        $this->disabled_at = null;
        return $this->save();
    }

    /**
     * Comprueba si el modelo está deshabilitado.
     *
     * @return bool
     */
    public function isDisabled(): bool
    {
        return $this->disabled_at !== null;
    }

    /**
     * Comprueba si el modelo está habilitado.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->disabled_at === null;
    }

    /**
     * Scope para filtrar solo modelos habilitados.
     */
    public static function scopeEnabled(): Builder
    {
        return self::whereNull('disabled_at');
    }

    /**
     * Scope para filtrar solo modelos deshabilitados.
     */
    public static function scopeDisabled(): Builder
    {
        return self::whereNotNull('disabled_at');
    }

    public function toggleEnabled(): bool
    {
        if ($this->isEnabled()) {
            $this->disable();
        } else {
            $this->enable();
        }

        return $this->isEnabled();
    }

    /**
     * Icono de estado.
     */
    public function getEnabledIconClass(): string
    {
        return $this->isEnabled()
            ? "fa-solid fa-circle-check text-success"
            : "fa-solid fa-circle-xmark text-secondary";
    }
}
