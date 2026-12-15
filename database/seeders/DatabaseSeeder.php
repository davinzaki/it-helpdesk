<?php

namespace Database\Seeders;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@helpdesk.test'],
            [
                'name' => 'Admin IT',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );

        $staffOne = User::updateOrCreate(
            ['email' => 'staff@helpdesk.test'],
            [
                'name' => 'Rina Kusuma',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'email_verified_at' => now(),
            ]
        );

        $staffTwo = User::updateOrCreate(
            ['email' => 'budi@helpdesk.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
                'email_verified_at' => now(),
            ]
        );

        if (Ticket::query()->exists()) {
            return;
        }

        Ticket::create([
            'user_id' => $staffOne->id,
            'title' => 'Tidak bisa terhubung ke VPN kantor',
            'description' => 'Sejak pagi ini klien VPN selalu timeout saat mencoba koneksi dari jaringan rumah.',
            'priority' => TicketPriority::High,
            'status' => TicketStatus::Open,
        ]);

        Ticket::create([
            'user_id' => $staffOne->id,
            'title' => 'Printer lantai 2 macet saat cetak PDF',
            'description' => 'Kertas sering tersangkut dan lampu indikator berkedip merah.',
            'priority' => TicketPriority::Medium,
            'status' => TicketStatus::InProgress,
        ]);

        Ticket::create([
            'user_id' => $staffTwo->id,
            'title' => 'Permintaan instalasi VS Code dan Git',
            'description' => 'Mohon bantu instalasi editor dan Git di laptop kerja baru untuk kebutuhan proyek.',
            'priority' => TicketPriority::Low,
            'status' => TicketStatus::Open,
        ]);

        Ticket::create([
            'user_id' => $staffTwo->id,
            'title' => 'Reset password akun email perusahaan',
            'description' => 'Akun terkunci setelah beberapa kali gagal login di perangkat baru.',
            'priority' => TicketPriority::High,
            'status' => TicketStatus::Closed,
        ]);
    }
}
