<?php

declare(strict_types=1);

namespace FlarePayments\Internal;

use FlarePayments\Exceptions\InvalidArgumentError;
use FlarePayments\Exceptions\InvalidResponseError;

/** @internal Confere os dados antes do envio. */
final class Entrada
{
    private const FILTROS = [
        'limit' => 'limit', 'startingAfter' => 'starting_after', 'createdGte' => 'created[gte]', 'createdLte' => 'created[lte]',
        'paymentMethod' => 'payment_method', 'status' => 'status', 'type' => 'type',
    ];

    public static function pedido(string $modelo, array $dados): array
    {
        $r = [];
        foreach ($dados as $nome => $v) {
            [$fio, $tipo] = Pedidos::CAMPOS[$modelo][$nome] ?? throw new InvalidArgumentError("Campo desconhecido: $nome");
            if ($v === null) {
                continue;
            }
            $certo = match ($tipo) {
                'str' => is_string($v),
                'int' => is_int($v),
                default => is_array($v),
            };
            if (!$certo) {
                throw new InvalidArgumentError("$nome com tipo invalido");
            }
            $r[$fio] = isset(Pedidos::CAMPOS[$tipo]) ? (object) self::pedido($tipo, $v) : ($tipo === 'map' ? (object) $v : $v);
        }
        return $r;
    }

    public static function referencia(mixed $v): string
    {
        if (!is_string($v) || !preg_match('/\A[0-9a-f]{8}(-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/i', $v)) {
            throw new InvalidArgumentError('referenceId precisa ser um UUID');
        }
        return $v;
    }

    public static function id(string $v): string
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/', $v)) {
            throw new InvalidArgumentError('Identificador vazio ou invalido');
        }
        return $v;
    }

    public static function filtros(array $dados, bool $aceitaTipo = false): array
    {
        $r = [];
        foreach ($dados as $nome => $v) {
            if (!isset(self::FILTROS[$nome]) || ($nome === 'type' && !$aceitaTipo)) {
                throw new InvalidArgumentError("Filtro desconhecido: $nome");
            }
            if ($v !== null) {
                $r[self::FILTROS[$nome]] = $v;
            }
        }
        return $r;
    }

    public static function todas(\Closure $buscar, array $filtros): \Generator
    {
        $vistos = isset($filtros['startingAfter']) ? [$filtros['startingAfter'] => true] : [];
        while (true) {
            $pagina = $buscar($filtros);
            // Confere a pagina inteira antes de entregar: um item repetido poderia ser somado duas vezes.
            foreach ($pagina->data as $item) {
                if ($item->id === '' || isset($vistos[$item->id])) {
                    throw new InvalidResponseError('A paginacao repetiu um item');
                }
                $vistos[$item->id] = true;
            }
            if ($pagina->hasMore && $pagina->data === []) {
                throw new InvalidResponseError('A paginacao nao avancou');
            }
            foreach ($pagina->data as $item) {
                yield $item;
            }
            if (!$pagina->hasMore) {
                return;
            }
            $filtros['startingAfter'] = $pagina->data[array_key_last($pagina->data)]->id;
        }
    }
}
