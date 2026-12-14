<?php

// Mensagens de validação em português, só para as regras usadas no BuscaVagas.
return [
    'required' => 'O campo :attribute é obrigatório.',
    'required_if' => 'O campo :attribute é obrigatório.',
    'string' => 'O campo :attribute deve ser um texto.',
    'numeric' => 'O campo :attribute deve ser um número.',
    'boolean' => 'O campo :attribute é inválido.',
    'date' => 'O campo :attribute não é uma data válida.',
    'url' => 'O campo :attribute deve ser um endereço completo, começando com http:// ou https://.',
    'enum' => 'O valor escolhido em :attribute é inválido.',
    'after' => 'O campo :attribute deve ser uma data posterior a :date.',
    'after_or_equal' => 'O campo :attribute não pode estar no passado.',
    'before_or_equal' => 'O campo :attribute não pode estar no futuro.',
    'min' => [
        'numeric' => 'O campo :attribute deve ser no mínimo :min.',
        'string' => 'O campo :attribute deve ter no mínimo :min caracteres.',
    ],
    'max' => [
        'numeric' => 'O campo :attribute deve ser no máximo :max.',
        'string' => 'O campo :attribute deve ter no máximo :max caracteres.',
    ],

    'attributes' => [
        'empresa' => 'empresa',
        'cargo' => 'cargo',
        'salario' => 'salário',
        'horario' => 'horário',
        'localizacao' => 'localização',
        'origem' => 'origem',
        'link' => 'link da vaga',
        'prazo_inscricao' => 'prazo de inscrição',
        'data_envio' => 'data de envio',
        'etapa' => 'etapa',
        'tipo' => 'tipo',
        'data_hora' => 'data e hora',
        'observacao' => 'observação',
    ],
];
