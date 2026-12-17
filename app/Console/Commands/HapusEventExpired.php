<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class HapusEventExpired extends Command
{
    protected $signature = 'event:hapus-expired';

    protected $description = 'Menghapus event yang tanggalnya sudah lewat';

    public function handle()
    {
        DB::table('daftar_event')
            ->where('tanggal_event', '<', now()->toDateString())
            ->delete();

        $this->info('Event expired berhasil dihapus.');

        return Command::SUCCESS;
    }
}