<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\Role;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class DomainSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Юридическое лицо', 'Индивидуальный предприниматель', 'Физическое лицо'] as $name) {
            CustomerType::query()->firstOrCreate(['name' => $name]);
        }

        foreach (['Мастер', 'Отчётчик', 'Администратор'] as $name) {
            Role::query()->firstOrCreate(['name' => $name]);
        }

        foreach (['Сборка', 'Сварка', 'Окраска'] as $name) {
            Stage::query()->firstOrCreate(['name' => $name]);
        }

        $adminRole = Role::query()->where('name', 'Администратор')->firstOrFail();
        User::query()->firstOrCreate(
            ['email' => 'admin@steel-planner.local'],
            [
                'role_id' => $adminRole->id,
                'first_name' => 'Админ',
                'last_name' => 'Системы',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
            ],
        );

        Customer::query()->firstOrCreate(
            ['TIN' => '0000000000'],
            [
                'type_id' => CustomerType::query()->where('name', 'Юридическое лицо')->firstOrFail()->id,
                'name' => 'Пример заказчика',
                'address' => 'г. Пример, ул. Примерная, 1',
            ],
        );
    }
}
