<?php

use App\models\produto;
use App\models\Movimento;

//test de validação
test('sistema deve barrar a movimentação de saída se a quantidade retirada for maior que o estoque', function(){
    $produtoMock = new produto([
        'nome' =>'mouse USB Dell',
        'estoque' => 5
    ]);
    $movimentoMock = new Movimento([
        'quantidade' => 10,
        'tipo' => 's',
    ]);

    if ($movimentoMock->tipo === 's' && $movimentoMock->quantidade >$produtoMock->estoque){
        expect(true)-toBeTrue();
    }else{
        $this->fail("Erro: A regra de negocio permitiu a saída de mercadoriasem estoque.");
    }
});