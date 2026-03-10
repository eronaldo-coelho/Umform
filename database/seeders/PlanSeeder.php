<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Básico',
                'slug' => 'basico',
                'price' => 0.00,
                'limit_forms' => 1,
                'features' => [
                    'design_responsivo' => true,
                    'respostas_ilimitadas' => true,
                    'compartilhamento_facil' => true,
                    'exportacao_dados' => true,
                    'remover_branding' => false,
                    'logica_condicional' => false,
                ]
            ],
            [
                'name' => 'Essencial',
                'slug' => 'essencial',
                'price' => 9.00,
                'limit_forms' => 5,
                'features' => [
                    'teste_7_dias' => true,
                    'design_responsivo' => true,
                    'respostas_ilimitadas' => true,
                    'compartilhamento_facil' => true,
                    'exportacao_dados' => true,
                    'remover_branding' => true,
                    'logica_condicional' => true,
                ]
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 19.00,
                'limit_forms' => 9999,
                'features' => [
                    'teste_7_dias' => true,
                    'design_responsivo' => true,
                    'respostas_ilimitadas' => true,
                    'compartilhamento_facil' => true,
                    'exportacao_dados' => true,
                    'remover_branding' => true,
                    'logica_condicional' => true,
                ]
            ]
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}