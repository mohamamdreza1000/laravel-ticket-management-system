<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Ticket;
use Illuminate\Console\Command;

class CloseOldTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:close-old-tickets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Closes tickets without any new posts for 7 days.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tickets = Ticket::where('updated_at', '<', Carbon::now()->subDays(7))->get();

        $count = 0;

        foreach ($tickets as $ticket) {
            if ($ticket->status !== 'closed') {
                $ticket->status = 'closed';

                $ticket->save();

                $count++;
            }
        }

        logger('Closed ' . $count . ' tickets due inactivity.');
    }
}
