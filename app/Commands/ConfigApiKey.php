<?php

declare(strict_types=1);

namespace App\Commands;

use LaravelZero\Framework\Commands\Command;
use Phar;

final class ConfigApiKey extends Command
{
    /**
     * The signature of the command.
     *
     * @var string
     */
    protected $signature = 'config:api-key
        {key : The Gemini API key (required)}';

    /**
     * The description of the command.
     *
     * @var string
     */
    protected $description = 'Configure the API key in the .env file';

    /**
     * Appends an `API_KEY` entry to the `.env` beside the running PHAR without replacing existing entries.
     * Creates the file if it does not exist. Without a running PHAR, the path resolves to `/.env`.
     *
     * @return void No value is returned.
     */
    public function handle(): void
    {
        $binaryDir = Phar::running(false);
        $envFilePath = pathinfo($binaryDir, PATHINFO_DIRNAME) . '/.env';
        $apiKey = 'API_KEY=' . $this->argument('key');

        if (! file_exists($envFilePath)) {
            touch($envFilePath);
        }

        file_put_contents($envFilePath, PHP_EOL . $apiKey, FILE_APPEND);
    }
}
