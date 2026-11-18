<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Process\Process;

class ServePublic extends Command
{
    protected $signature = 'serve:public {--port=8000 : Port lokal untuk server Laravel}';

    protected $description = 'Menjalankan server Laravel dan membuka tunnel ngrok';

    public function handle(): int
    {
        $port = filter_var($this->option('port'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);

        if ($port === false) {
            $this->error('Port harus berupa angka antara 1 dan 65535.');

            return self::FAILURE;
        }

        $binary = PHP_OS_FAMILY === 'Windows' ? 'ngrok.exe' : 'ngrok';
        $ngrokPath = base_path('bin/' . $binary);

        if (! is_file($ngrokPath)) {
            $this->error("File ngrok tidak ditemukan: {$ngrokPath}");

            return self::FAILURE;
        }

        $laravelProcess = new Process([
            PHP_BINARY,
            base_path('artisan'),
            'serve',
            '--host=127.0.0.1',
            "--port={$port}",
        ], base_path());
        $laravelProcess->setTimeout(null);
        $ngrokProcess = null;

        try {
            $this->info("Menyalakan Laravel di port {$port}...");
            $laravelProcess->start();
            usleep(300000);

            if (! $laravelProcess->isRunning()) {
                $this->error('Server Laravel gagal dijalankan.');
                $this->showProcessOutput($laravelProcess);

                return self::FAILURE;
            }

            $ngrokArguments = [
                $ngrokPath,
                'http',
                "127.0.0.1:{$port}",
            ];
            $domain = config('services.ngrok.domain');

            if (filled($domain)) {
                $ngrokArguments[] = "--url={$domain}";
            }

            $ngrokProcess = new Process($ngrokArguments, base_path());
            $ngrokProcess->setTimeout(null);
            $ngrokProcess->start();

            $deadline = microtime(true) + 15;
            $publicUrl = null;

            while (
                $laravelProcess->isRunning()
                && $ngrokProcess->isRunning()
                && microtime(true) < $deadline
            ) {
                $publicUrl = $this->getPublicUrl();

                if ($publicUrl !== null) {
                    break;
                }

                usleep(300000);
            }

            if (! $laravelProcess->isRunning()) {
                $this->error('Server Laravel berhenti sebelum tunnel siap.');
                $this->showProcessOutput($laravelProcess);

                return self::FAILURE;
            }

            if (! $ngrokProcess->isRunning()) {
                $this->error('Ngrok berhenti sebelum tunnel siap.');
                $this->showProcessOutput($ngrokProcess);

                return self::FAILURE;
            }

            if ($publicUrl === null) {
                $this->error('Tunnel ngrok belum siap. Periksa authtoken/domain dan coba lagi.');
                $this->showProcessOutput($ngrokProcess);
                $this->line('Dashboard ngrok lokal: http://127.0.0.1:4040');

                return self::FAILURE;
            }

            $this->newLine();
            $this->line("Lokal  : http://127.0.0.1:{$port}");
            $this->info("Publik : {$publicUrl}");
            $this->newLine();
            $this->comment('Tekan Ctrl+C untuk menghentikan server dan tunnel.');

            while ($laravelProcess->isRunning() && $ngrokProcess->isRunning()) {
                usleep(500000);
            }

            if (! $laravelProcess->isRunning()) {
                $this->error('Server Laravel berhenti.');
                $this->showProcessOutput($laravelProcess);
            } else {
                $this->error('Proses ngrok berhenti.');
                $this->showProcessOutput($ngrokProcess);
            }

            return self::FAILURE;
        } finally {
            if ($ngrokProcess !== null && $ngrokProcess->isRunning()) {
                $ngrokProcess->stop(3);
            }

            if ($laravelProcess->isRunning()) {
                $laravelProcess->stop(3);
            }
        }
    }

    private function getPublicUrl(): ?string
    {
        try {
            $response = Http::timeout(1)->get('http://127.0.0.1:4040/api/tunnels');
        } catch (ConnectionException) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $tunnels = $response->json('tunnels', []);

        if (! is_array($tunnels)) {
            return null;
        }

        foreach ($tunnels as $tunnel) {
            $url = $tunnel['public_url'] ?? null;

            if (is_string($url) && str_starts_with($url, 'https://')) {
                return $url;
            }
        }

        return null;
    }

    private function showProcessOutput(Process $process): void
    {
        $output = trim($process->getErrorOutput() . PHP_EOL . $process->getOutput());

        if ($output !== '') {
            $this->line($output);
        }
    }
}
