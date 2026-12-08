<?php

namespace App\Http\Controllers;

use App\Models\System\Installation;
use Illuminate\Support\Facades\Artisan;

class SynchController extends Controller
{
    public function index()
    {
        Installation::executeSchemaDatabase();

        $exitCode = Artisan::call('migrate', ['--force' => true]);
        $migrationOutput = trim(Artisan::output());

        $message = 'updating schema done';
        if ($migrationOutput !== '') {
            $message .= PHP_EOL.$migrationOutput;
        }

        return response($message, $exitCode === 0 ? 200 : 500)
            ->header('Content-Type', 'text/plain');
    }
}
