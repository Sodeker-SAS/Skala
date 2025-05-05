<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

use App\Models\contratos;
use App\Models\radicaciones;

class NasStorageService
{
    /**
     * Tamaño máximo en bytes (25 MB)
     */
    protected int $maxSize = 25 * 1024 * 1024;

    /**
     * Extensiones de archivos permitidas
     */
    protected array $allowedExtensions = [
      'xls', 'pdf', 'xlsx', 'png','PNG', 'doc', 'docx', 'eml', 'jpeg', 'dwg', 'msg', 'jpg', 'heic', 'xlsm', 'crdownload', 'jfif', 'tif', 'rtf', 'mc3', 'txt', 'dxf', '7z', 'rar', 'zip',
    ];  

    public function obtenerPathNas(string $tipo_archivo, $id_registro): string {
        try {
            if ( $tipo_archivo == 'Terceros' ) {
                $id_tercero = $id_registro;

                $path = "Terceros/{$id_registro}/";
            }
            else if ( $tipo_archivo == 'Contratos' ) {
                $id_contrato = $id_registro;

                $path = "Contratos/{$id_registro}/";
            }
            else if ( $tipo_archivo == 'seguimiento-contrato' ) {
                $id_contrato = $id_registro;

                $path = "Contratos/{$id_registro}/Seguimientos/";
            }
            else if ( $tipo_archivo == 'seguimiento-radicado' ) {
                $id_contrato = radicaciones::find($id_registro)->idContrato;
                $id_radicado = $id_registro;

                $path = "Radicados/{$id_radicado}/Seguimientos/";
            }
            else if ( $tipo_archivo == 'Radicados' ) {
                $id_radicado = $id_registro;

                $path = "Radicados/{$id_radicado}/";
            }

            return $path;
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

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
    public function upload(UploadedFile $file, string $tipo_archivo, $id_registro): string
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

        // 4) Crear ruta en NAS
        $path = $this->obtenerPathNas($tipo_archivo, $id_registro);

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

    /**
     * Descarga un archivo del NAS y lo guarda localmente.
     *
     * @param  string  $path Ruta del archivo en el NAS
     * @return \Illuminate\Http\JsonResponse
     */

    public function download(string $path)
    {
        try {
            $file = $path;
            $extension = pathinfo($file, PATHINFO_EXTENSION);
    
            // 2) Intentamos leer desde SFTP
            try {
                $content = Storage::disk('nas')->get($file);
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


    /**
     * Elimina un archivo del NAS.
     *
     * @param  string  $path Ruta del archivo en el NAS
     * @return array
     */

    public function delete(string $path)
    {
        try {
            if (empty($path)) {
                return [
                    'status' => 'error',
                    'message' => 'La ruta del archivo está vacía.'
                ];
            }

            if (!Storage::disk('nas')->exists($path)) {
                return [
                    'status' => 'warning',
                    'message' => 'El archivo no existe en el NAS.'
                ];
            }

            // Eliminar el archivo del NAS
            Storage::disk('nas')->delete($path);

            return [
                'status' => 'success',
                'message' => 'Archivo eliminado correctamente del NAS.'
            ];

        } catch (\Throwable $th) {
            // Opcional: loguea el error para seguimiento
            Log::error('Error al eliminar archivo NAS: ' . $th->getMessage());

            return [
                'status' => 'error',
                'message' => 'Error al eliminar el archivo.',
                'error' => $th->getMessage()
            ];
        }
    }

}
