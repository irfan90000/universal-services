<?php


namespace App\Services;

use Illuminate\Support\Str;

class Supervisor
{
    public function checkIfRunning()
    {
        exec("ps aux", $processes);
        $running = false;
        foreach ($processes as $process) {
            if (Str::contains($process, 'supervisord')) {
                $running = true;
                break;
            }
        }

        return $running;
    }

    public function start()
    {
        exec("sudo supervisord", $out);
        return $this->checkIfRunning();
    }
}
