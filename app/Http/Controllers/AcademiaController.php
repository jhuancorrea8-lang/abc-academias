<?php

namespace App\Http\Controllers;

use App\Services\JsonStorage;
use Illuminate\Http\JsonResponse;

class AcademiaController extends Controller
{
    public function __construct(private JsonStorage $storage)
    {
    }

    /* ---------- Planos ---------- */

    public function planos(): JsonResponse
    {
        return response()->json($this->ativos('planos'));
    }

    public function plano(int $id): JsonResponse
    {
        $plano = $this->storage->encontrar('planos', $id);

        if (!$plano || !($plano['ativo'] ?? false)) {
            return response()->json(['erro' => 'Plano não encontrado.'], 404);
        }

        return response()->json($plano);
    }

    /* ---------- Modalidades ---------- */

    public function modalidades(): JsonResponse
    {
        $lista = array_map(fn ($m) => [
            'id'        => $m['id'],
            'nome'      => $m['nome'],
            'descricao' => $m['descricao'],
            'imagem'    => $m['imagem'] ?? null,
        ], $this->ativos('modalidades'));

        return response()->json($lista);
    }

    public function modalidade(int $id): JsonResponse
    {
        $modalidade = $this->modalidadeAtiva($id);

        if (!$modalidade) {
            return response()->json(['erro' => 'Modalidade não encontrada.'], 404);
        }

        return response()->json($modalidade);
    }

    public function horarios(int $id): JsonResponse
    {
        $modalidade = $this->modalidadeAtiva($id);

        if (!$modalidade) {
            return response()->json(['erro' => 'Modalidade não encontrada.'], 404);
        }

        $nomes = [];
        foreach ($modalidade['professores_ids'] ?? [] as $professorId) {
            $professor = $this->storage->encontrar('professores', $professorId);

            if ($professor && ($professor['ativo'] ?? false)) {
                $nomes[] = $professor['nome'];
            }
        }

        return response()->json([
            'modalidade' => $modalidade['nome'],
            'professor'  => $nomes ? implode(' e ', $nomes) : 'A definir',
            'horarios'   => $modalidade['horarios'] ?? [],
        ]);
    }

    /* ---------- Professores ---------- */

    public function professores(): JsonResponse
    {
        return response()->json($this->ativos('professores'));
    }

    /* ---------- Auxiliares ---------- */

    private function ativos(string $arquivo): array
    {
        return array_values(array_filter(
            $this->storage->todos($arquivo),
            fn ($item) => $item['ativo'] ?? false
        ));
    }

    private function modalidadeAtiva(int $id): ?array
    {
        $m = $this->storage->encontrar('modalidades', $id);

        return ($m && ($m['ativo'] ?? false)) ? $m : null;
    }
}