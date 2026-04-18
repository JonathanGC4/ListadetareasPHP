<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Crear un usuario de prueba
        $user = User::create([
            'name'     => 'Test User',
            'email'    => 'test@test.com',
            'password' => bcrypt('password123')
        ]);

        // Crear tareas para ese usuario
        Task::create([
            'title'       => 'Aprender Laravel',
            'description' => 'Estudiar APIs REST con Laravel',
            'status'      => 'in_progress',
            'user_id'     => $user->id
        ]);

        Task::create([
            'title'       => 'Aprender Vue.js',
            'description' => 'Consumir API desde Vue 3',
            'status'      => 'pending',
            'user_id'     => $user->id
        ]);

        Task::create([
            'title'       => 'Preparar entrevista BID',
            'description' => 'Repasar HTTP codes, SQL y JS',
            'status'      => 'in_progress',
            'user_id'     => $user->id
        ]);
    }
}
