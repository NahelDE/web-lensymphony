<?php

namespace App\Services;

use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class LenSymphonyService
{
    protected $javaJarPath;
    protected $storagePath;

    public function __construct()
    {
        // On cherche le chemin configuré dans le .env
        $configured = env('LENSYMPHONY_JAR_PATH');

        $candidates = [];
        if ($configured) {
            $candidates[] = $configured;
        }

        // Emplacement par défaut si rien n'est mis dans le .env
        $candidates[] = base_path('storage/app/jars/LenSymphony.jar');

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
                "\n\nSolution : vérifiez votre fichier .env ou placez le JAR dans storage/app/jars/"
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
     */
    public function generateFromMusicXML(string $musicxmlPath, string $outputFilename, array $instruments = [], int $timeout = 60): string
    {
        if (!file_exists($this->javaJarPath)) {
            throw new \RuntimeException("Le JAR principal est introuvable : {$this->javaJarPath}");
        }

        if (!file_exists($musicxmlPath)) {
            throw new \RuntimeException("Fichier MusicXML introuvable : {$musicxmlPath}");
        }

        // Préparation du fichier de sortie
        $outputFile = $this->storagePath . DIRECTORY_SEPARATOR . $outputFilename;

        // --- CONFIGURATION DE LA COMMANDE JAVA ---

        // On récupère le dossier contenant le JAR pour inclure les dépendances (picocli)
        $jarDirectory = dirname($this->javaJarPath);
        $classpath = $jarDirectory . DIRECTORY_SEPARATOR . '*';

        // On utilise la classe Main que nous avons identifiée
        $mainClass = env('LENSYMPHONY_MAIN_CLASS', 'fr.univartois.butinfo.lensymphony.LenSymphony');

        // Construction de la commande avec la syntaxe qui a fonctionné dans ton terminal
        $cmd = [
            'java',
            '-cp', $classpath,
            $mainClass,
            '--input=' . $musicxmlPath,
            '--output=' . $outputFile,
        ];

        // Ajout des voix/instruments si présents (le JAR attend --voice)
        if (!empty($instruments)) {
            $cmd[] = '--voice=' . implode(',', $instruments);
        }

        // Exécution du processus
        $process = new Process($cmd);
        $process->setTimeout($timeout);
        $process->run();

        if (!$process->isSuccessful()) {
            $err = trim($process->getErrorOutput() . ' ' . $process->getOutput());
            throw new \RuntimeException('Erreur lors de la génération : ' . ($err ?: 'Le processus Java a échoué sans message.'));
        }

        // Retourner le chemin relatif pour l'accès web
        return 'arrangements/' . $outputFilename;
    }
}
