<?php

namespace App\Exceptions;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class QuotaException extends RuntimeException
{
    public static function insufficient(): self
    {
        return new self('Kuota tidak mencukupi. Silakan ajukan permintaan kuota ke admin terlebih dahulu.');
    }

    public static function noChange(int $balance): self
    {
        return new self("Kuota sudah bernilai {$balance}.");
    }

    public function render(Request $request): RedirectResponse
    {
        return back()->with('error', $this->getMessage());
    }
}
