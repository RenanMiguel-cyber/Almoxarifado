<?php

namespace App\Filament\Resources\Movimentos\Pages;

use App\Filament\Resources\Movimentos\MovimentoResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Produto;
use App\Models\Movimento;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;
    // Hook para verificar se há estoque suficiente antes da saída
    protected function beforeCreate(): void
    {
        // Obtém os dados enviados
        $data = $this->data;

        // Busca o produto pelo ID informado
        $produto = Produto::find($data['produto_id']);

        // Obtém quantidade e tipo da movimentação
        $quantidade = $data['quantidade'];
        $tipo = $data['tipo'];

        // Verifica se é uma saída e se o estoque é insuficiente
        if ($tipo === 's' && $quantidade > $produto->estoque) {

            Notification::make()
                ->danger()
                ->title('Estoque Insuficiente!')
                ->body(
                    "O estoque de '{$produto->nome}' é de apenas {$produto->estoque}, "
                    . "mas você tentou retirar {$quantidade}."
                )
                ->send();

            // Impede a criação da movimentação
            $this->halt();
        }
    }
    // Hook executado após a criação do registro
    protected function afterCreate(): void
    {
        $movimento = $this->getRecord();
        $produto = $movimento->produto;

        // Entrada: adiciona ao estoque
        if ($movimento->tipo === 'e') {
            $produto->increment('estoque', $movimento->quantidade);
            return;
        }

        // Saída: remove do estoque
        $produto->decrement('estoque', $movimento->quantidade);
    }
}
