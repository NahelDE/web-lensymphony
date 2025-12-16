<?php

namespace App\Services;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class LenSymphonyService
{
    protected $javaJarPath;
    protected $storagePath;

    public function __construct()
    {
        $configured = env('LENSYMPHONY_JAR_PATH');

        $candidates = [];
        if ($configured) {
            $candidates[] = $configured;
        }

        // Emplacements alternatifs raisonnables
        $candidates[] = base_path('tools/LenSymphony.jar');

        // Normaliser et garder le premier existant
        $found = null;
        foreach ($candidates as $c) {
            if (!$c) continue;
            $path = Str::replaceFirst('file://', '', $c);
            if (file_exists($path)) {
                $found = $path;
                break;
            }
        }

        if ($found === null) {
            $list = implode("\n - ", $candidates);
            throw new \RuntimeException(
                "LenSymphony.jar introuvable. Recherché dans :\n - " . $list .
                "\n\nSolution : placez LenSymphony.jar dans l'un de ces emplacements ou configurez la variable LEN_SYMPHONY_JAR dans votre .env, par ex.\nLEN_SYMPHONY_JAR=\"/full/path/to/LenSymphony.jar\"\n\nEnsuite exécutez : php artisan config:clear"
            );
        }

        $this->javaJarPath = $found;
        $this->storagePath = storage_path('app/public/arrangements');

        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0755, true);
        }
    }

    /**
     * Génère un fichier WAV à partir d'un MusicXML.
     *
     * @param string $musicxmlPath chemin absolu vers le fichier MusicXML
     * @param string $outputFilename nom de sortie (ex: arrangement-123.wav)
     * @param array $instruments liste d'instruments (optionnel) ex: ['Piano','Violin']
     * @param int $timeout secondes max pour l'exécution
     * @return string chemin relatif (depuis storage/public) du fichier wav généré
     * @throws \RuntimeException
     */
    public function generateFromMusicXML(string $musicxmlPath, string $outputFilename, array $instruments = [], int $timeout = 60): string
    {
        if (!file_exists($this->javaJarPath)) {
            throw new \RuntimeException("LenSymphony.jar introuvable dans {$this->javaJarPath}");
        }

        if (!file_exists($musicxmlPath)) {
            throw new \RuntimeException("Fichier MusicXML introuvable : {$musicxmlPath}");
        }

        // Préparer outputFile (déjà présent)
        $outputFile = $this->storagePath . DIRECTORY_SEPARATOR . $outputFilename;

// Récupération de la config (mettre ces clés dans .env si besoin)
        $template = env('LENSYMPHONY_CMD_TEMPLATE');
        $mainClass = env('LENSYMPHONY_MAIN_CLASS');
        $jarPath = $this->javaJarPath;

// Construire la commande selon la configuration
        if ($template) {
            // template shell avec placeholders {input}, {output}, {instruments}
            $instrumentsArg = !empty($instruments) ? implode(',', $instruments) : '';
            $shellCmd = str_replace(
                ['{input}', '{output}', '{instruments}', '{jar}'],
                [$musicxmlPath, $outputFile, $instrumentsArg, $jarPath],
                $template
            );

            if (stripos(PHP_OS, 'WIN') === 0) {
                $process = new Process(['cmd', '/c', $shellCmd]);
            } else {
                $process = Process::fromShellCommandline($shellCmd);
            }
        } else {
            if ($mainClass) {
                // java -cp <jar> <MainClass> --input ... --output ...
                $cmd = [
                    'java',
                    '-cp',
                    $jarPath,
                    $mainClass,
                    '--input', $musicxmlPath,
                    '--output', $outputFile,
                ];
            } else {
                // fallback : java -jar <jar> --input ... --output ...
                $cmd = [
                    'java',
                    '-jar',
                    $jarPath,
                    '--input', $musicxmlPath,
                    '--output', $outputFile,
                ];
            }

            if (!empty($instruments)) {
                $cmd[] = '--instruments';
                $cmd[] = implode(',', $instruments);
            }

            $process = new Process($cmd);
        }

        $process->setTimeout($timeout);
        $process->run();


        if (!$process->isSuccessful()) {
            $err = trim($process->getErrorOutput() . ' ' . $process->getOutput());
            throw new \RuntimeException('Échec de la génération WAV : ' . ($err ?: 'commande inconnue'));
        }

        // Retourner le chemin relatif pour storage/public
        return 'arrangements/' . $outputFilename;
    }
}
