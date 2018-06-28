<?php

namespace App\Console\Commands;

use App\Http\Controllers\MainController;
use Illuminate\Console\Command;

class SendData extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:data {metric} {data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sends data to databox. \<metric\> \<value\> as parameters';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {
//        MainController::Send2Databox($this->argument('metric'),$this->argument('data'));
        MainController::GetServiceData();
    }
}
