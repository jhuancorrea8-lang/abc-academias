<?php

namespace App\Services;

use RuntimeException;

class JsonStorage
{
    private function caminho(string $nome): string
    {
        return storage_path("app/data/{$nome}.json");
    }

    public function todos(string $nome): array
    {
        $arquivo = $this->caminho($nome);

        if (!is_file($arquivo)) {
            return [];
        }

        $dados = json_decode(file_get_contents($arquivo), true);

        return is_array($dados) ? $dados : [];
    }

    public function encontrar(string $nome, int $id): ?array
    {
        foreach ($this->todos($nome) as $item) {
            if (($item['id'] ?? null) === $id) {
                return $item;
            }
        }

        return null;
    }

    public function salvar(string $nome, array $dados): void
    {
        $arquivo = $this->caminho($nome);

        if (!is_dir(dirname($arquivo))) {
            mkdir(dirname($arquivo), 0775, true);
        }

        $json = json_encode(
            array_values($dados),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if (file_put_contents($arquivo, $json, LOCK_EX) === false) {
            throw new RuntimeException("Não foi possível gravar {$nome}.json");
        }
    }

    public function proximoId(string $nome): int
    {
        $ids = array_column($this->todos($nome), 'id');

        return $ids ? max($ids) + 1 : 1;
    }
}