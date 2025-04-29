<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class NasStorageService
{
    /**
     * Tamaño máximo en bytes (25 MB)
     */
    protected int $maxSize = 25 * 1024 * 1024;

    /**
     * Extensiones permitidas
     */
    protected array $allowedExtensions = [
      'xls', 'pdf', 'xlsx', 'png', 'doc', 'docx', 'eml', 'jpeg', 'dwg', 'msg', 'jpg', 'heic', 'xlsm', 'crdownload', 'jfif', 'tif', 'rtf', 'mc3', 'txt', 'dxf', '7z', 'rar', 'zip',
    ];  

    /**
     * Sube un archivo al NAS validando tamaño, extensión y nombre.
     *
     * @param  string        $path     Ruta en el NAS (ej: "Terceros/1234")
     * @param  UploadedFile  $file     El archivo subido desde el request
     * @param  string|null   $filename Nombre deseado (sin extensión). Si es null, se deriva del original
     * @return string                  Ruta completa devuelta por el driver SFTP
     *
     * @throws ValidationException     Si falla la validación de tamaño o extensión
     * @throws \RuntimeException       Si falla la subida
     */
    public function upload(string $path, UploadedFile $file): string
    {
        // 1) Validación con Validator
        $validator = Validator::make(
            ['file' => $file],
            ['file' => "required|file|max:".($this->maxSize/1024)."|mimes:".implode(',', $this->allowedExtensions)]
        );
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // 2) Determinar extensión y nombre base
        $ext = strtolower($file->getClientOriginalExtension());

        // 3) Sanitizar nombre (quita acentos, espacios, caracteres inválidos)
        $filenameBase = Str::random(40) . '-' . now()->format('Ymd');
        $safeName = "{$filenameBase}.{$ext}";

        // 4) Prevenir path traversal
        $path = trim($path, '/');
        if (Str::contains($path, ['..', '~'])) {
            throw new \InvalidArgumentException("Ruta no válida: {$path}");
        }

        // 5) Subida al NAS
        try {
            return Storage::disk('nas')->putFileAs($path, $file, $safeName);
        } catch (\Throwable $e) {
            \Log::error("Error al subir a NAS: ".$e->getMessage());
            throw new \RuntimeException("No se pudo subir el archivo al NAS.");
        }
    }

    public function download(string $path)
    {
        try {
            
            // 1) Ruta remota dentro de tu SFTP (tal como la tienes en tu disk 'nas')
            $path = 'Contratos/2360/Parcial_Java_Sistema_de_Informacion_Proyecto_Segundo_Corte_(3)-1747487501_1745877770.pptx';
            $extension = pathinfo($path, PATHINFO_EXTENSION);
    
            // 2) Intentamos leer desde SFTP
            try {
                $content = Storage::disk('nas')->get($path);
            } catch (\Throwable $e) {
                abort(404, "No se pudo leer el archivo en NAS: {$e->getMessage()}");
            }
    
            // 3) Preparamos ruta local absoluta
            $dir       = storage_path('app/public/nas');
            $filename  = Str::uuid()->toString() . '.' . $extension;
            $fullLocal = $dir . DIRECTORY_SEPARATOR . $filename;
    
            // 4) Creamos carpeta si no existe
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
    
            // 5) Guardamos el fichero localmente
            file_put_contents($fullLocal, $content);
    
            // 6) Verificamos que realmente exista antes de enviarlo
            if (! file_exists($fullLocal)) {
                abort(500, "El archivo local no se creó: {$fullLocal}");
            }
    
            // 7) Lo devolvemos inline
            return response()->json([
                'url' => url('storage/nas/' . $filename),
                'filename' => $filename,
                'mimeType' => mime_content_type($fullLocal)
            ]); 

        } catch (\Throwable $th) {
            // Manejo de errores
            // Puedes registrar el error o devolver una respuesta adecuada
            return response()->json(['error' => 'Error al procesar la solicitud'], 500);
        }
    }
}
