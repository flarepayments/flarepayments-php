<?php

declare(strict_types=1);

namespace FlarePayments\Internal;

abstract class Modelo
{
    public const CAMPOS = [];

    /** @internal */
    public static function ler(mixed $dados): static
    {
        if (!$dados instanceof \stdClass) {
            throw new RespostaInvalida(static::class . ' nao e um objeto');
        }
        $valores = [];
        foreach (static::CAMPOS as [$fio, $nome, $tipo, $modelo, $obrigatorio, $nulo]) {
            $v = $dados->{$fio} ?? null;
            if ($v === null) {
                if (($obrigatorio && !property_exists($dados, $fio)) || !$nulo) {
                    throw new RespostaInvalida("campo $fio ausente");
                }
                $valores[$nome] = null;
                continue;
            }
            $certo = match ($tipo) {
                'str' => is_string($v),
                'int' => is_int($v),
                'bool' => is_bool($v),
                'dec' => is_int($v) || (is_float($v) && (float) number_format($v, 2, '.', '') === $v),
                '[]modelo' => is_array($v),
                default => true,
            };
            if (!$certo) {
                throw new RespostaInvalida("campo $fio com tipo inesperado");
            }
            $valores[$nome] = match ($tipo) {
                'modelo' => $modelo::ler($v),
                '[]modelo' => array_map($modelo::ler(...), $v),
                // Valor em reais como texto com duas casas, sem ponto flutuante para quem usa.
                'dec' => number_format((float) $v, 2, '.', ''),
                default => $v,
            };
        }
        return new static(...$valores);
    }

    /** Nomes de campo da API, sem os ausentes. */
    public function toArray(): array
    {
        $r = [];
        foreach (static::CAMPOS as [$fio, $nome, $tipo]) {
            $v = $this->{$nome};
            if ($v !== null) {
                $r[$fio] = match ($tipo) {
                    'modelo' => $v->toArray(),
                    '[]modelo' => array_map(static fn (Modelo $x) => $x->toArray(), $v),
                    default => $v,
                };
            }
        }
        return $r;
    }
}
