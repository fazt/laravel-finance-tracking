<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@finance.test'],
            ['name' => 'Usuario Demo', 'password' => Hash::make('password')]
        );

        if ($user->categories()->count() === 0) {
            $defaults = [
                ['name' => 'Salario', 'type' => 'income', 'color' => '#22c55e'],
                ['name' => 'Freelance', 'type' => 'income', 'color' => '#10b981'],
                ['name' => 'Comida', 'type' => 'expense', 'color' => '#ef4444'],
                ['name' => 'Transporte', 'type' => 'expense', 'color' => '#f97316'],
                ['name' => 'Vivienda', 'type' => 'expense', 'color' => '#8b5cf6'],
                ['name' => 'Ocio', 'type' => 'expense', 'color' => '#ec4899'],
                ['name' => 'Servicios', 'type' => 'expense', 'color' => '#eab308'],
            ];
            foreach ($defaults as $c) {
                $user->categories()->create($c);
            }
        }

        if ($user->transactions()->count() > 0) {
            return;
        }

        $incomeCats = $user->categories()->income()->pluck('id')->all();
        $expenseCats = $user->categories()->expense()->pluck('id')->all();

        for ($m = 5; $m >= 0; $m--) {
            $base = Carbon::now()->subMonths($m);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $incomeCats[array_rand($incomeCats)],
                'type' => 'income',
                'amount' => rand(1800, 2600),
                'description' => 'Ingreso mensual',
                'occurred_on' => $base->copy()->startOfMonth()->addDays(rand(0, 3)),
            ]);

            $numExpenses = rand(8, 14);
            for ($i = 0; $i < $numExpenses; $i++) {
                Transaction::create([
                    'user_id' => $user->id,
                    'category_id' => $expenseCats[array_rand($expenseCats)],
                    'type' => 'expense',
                    'amount' => rand(8, 320) + (rand(0, 99) / 100),
                    'description' => 'Gasto de ejemplo',
                    'occurred_on' => $base->copy()->startOfMonth()->addDays(rand(0, 27)),
                ]);
            }
        }
    }
}
