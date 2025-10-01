<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowing;

class SanctionLateUsers extends Command
{
    protected $signature = 'sanction:late-users';
    protected $description = 'Beri sanksi otomatis pada user yang telat mengembalikan buku';

    public function handle()
    {
        $lateBorrowings = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        foreach ($lateBorrowings as $borrowing) {
            $user = $borrowing->user;
            if (!$user->is_sanctioned) {
                $user->is_sanctioned = 1;
                $user->save();
            }
        }

        $this->info('Sanksi otomatis diberikan ke user yang telat.');
    }
}