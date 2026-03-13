<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ChatMessage;
use Carbon\Carbon;

class ClearChatHistory extends Command
{
    protected $signature = 'chat:clear-history';
    protected $description = 'Hapus history chat setiap hari';

    public function handle()
    {
        ChatMessage::where('created_at', '<', Carbon::now()->startOfDay())
            ->delete();

        $this->info('History chat berhasil dibersihkan');
    }
}
