<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use ZipArchive;

class AnexoFinanciamientoPdfController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'documento' => ['required', 'file', 'max:2048'],
            'dni' => ['nullable', 'regex:/^\d{8}$/'],
        ]);

        $document = $request->file('documento');
        if (strtolower($document->getClientOriginalExtension()) !== 'docx') {
            return response()->json(['message' => 'El archivo generado no es un documento Word válido.'], 422);
        }

        $zip = new ZipArchive();
        if ($zip->open($document->getRealPath()) !== true) {
            return response()->json(['message' => 'No se pudo leer el documento Word.'], 422);
        }
        $isDocx = $zip->locateName('[Content_Types].xml') !== false
            && $zip->locateName('word/document.xml') !== false;
        $zip->close();
        if (! $isDocx) {
            return response()->json(['message' => 'El archivo no contiene una estructura DOCX válida.'], 422);
        }

        $workDir = str_replace('/', DIRECTORY_SEPARATOR, storage_path('app/anexo-pdf/'.Str::uuid()));
        File::ensureDirectoryExists($workDir);
        $docxPath = $workDir.DIRECTORY_SEPARATOR.'Anexo_01.docx';
        $pdfPath = $workDir.DIRECTORY_SEPARATOR.'Anexo_01.pdf';

        try {
            File::copy($document->getRealPath(), $docxPath);
            $binary = config('services.libreoffice.binary');
            $environment = [];
            if (PHP_OS_FAMILY === 'Windows') {
                // Laragon's web process includes variables that interfere with LibreOffice.
                $environment = array_fill_keys(array_keys(getenv()), false);
                foreach (['SystemRoot', 'windir', 'USERPROFILE', 'APPDATA', 'LOCALAPPDATA', 'TEMP', 'TMP', 'HOMEDRIVE', 'HOMEPATH'] as $name) {
                    if (($value = getenv($name)) !== false) {
                        $environment[$name] = $value;
                    }
                }
                $environment['PATH'] = dirname($binary).';'.getenv('SystemRoot').'\\System32;'.getenv('SystemRoot');
            }
            $profilePath = str_replace('\\', '/', $workDir.DIRECTORY_SEPARATOR.'profile');
            $profileUri = PHP_OS_FAMILY === 'Windows' ? 'file:///'.$profilePath : 'file://'.$profilePath;
            $process = new Process([
                $binary,
                '-env:UserInstallation='.$profileUri,
                '--headless',
                '--convert-to',
                'pdf:writer_pdf_Export',
                '--outdir',
                $workDir,
                $docxPath,
            ], base_path(), $environment);
            $process->setTimeout(60);
            $process->run();

            if (! $process->isSuccessful() || ! is_file($pdfPath)) {
                Log::warning('Anexo PDF conversion failed.', [
                    'exit_code' => $process->getExitCode(),
                    'error' => $process->getErrorOutput(),
                ]);
                File::deleteDirectory($workDir);
                return response()->json(['message' => 'No se pudo convertir el documento Word a PDF.'], 503);
            }

            $filename = 'Anexo_01_'.($request->input('dni') ?: 'UNAMBA').'.pdf';
            return response()->streamDownload(function () use ($pdfPath, $workDir) {
                try {
                    readfile($pdfPath);
                } finally {
                    File::deleteDirectory($workDir);
                }
            }, $filename, [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'no-store',
            ]);
        } catch (\Throwable $exception) {
            File::deleteDirectory($workDir);
            report($exception);
            return response()->json(['message' => 'El servicio de conversión a PDF no está disponible.'], 503);
        }
    }
}
