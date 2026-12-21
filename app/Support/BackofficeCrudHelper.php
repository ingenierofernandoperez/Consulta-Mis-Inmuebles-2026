<?php

namespace App\Support;

use Illuminate\Http\Request;

class BackofficeCrudHelper
{
    /**
     * Redimensiona una imagen de forma segura si Intervention\Image y GD están disponibles.
     * Nunca lanza Error 500 si la extensión/paquete no está activo en producción.
     */
    public static function safeResize($filePath, ?int $width = null, ?int $height = null): void
    {
        try {
            if (!class_exists(\Intervention\Image\Facades\Image::class)) {
                return;
            }
            $path = is_object($filePath) && method_exists($filePath, 'getPathname')
                ? $filePath->getPathname()
                : (string) $filePath;
            if ($path === '' || !file_exists($path)) {
                return;
            }
            $img = \Intervention\Image\Facades\Image::make($path);
            if ($width !== null && $height !== null) {
                $img->resize($width, $height);
            } elseif ($width !== null || $height !== null) {
                $img->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }
            $img->save($path);
        } catch (\Throwable $e) {
            // Mantener el archivo original subido intacto sin interrumpir el guardado
        }
    }

    /**
     * Renderiza la vista unificada y moderna de Papelera / Restauración para cualquier módulo.
     */
    public static function renderRestoreView(
        string $modelClass,
        string $moduleTitle,
        string $indexRoute,
        string $restorePostRoute
    ) {
        $items = collect();
        try {
            if (in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($modelClass), true)) {
                $items = $modelClass::onlyTrashed()->latest('deleted_at')->get();
            }
        } catch (\Throwable $e) {
            $items = collect();
        }

        return view('theme.backoffice.pages.shared.restore', [
            'items' => $items,
            'moduleTitle' => $moduleTitle,
            'indexRoute' => $indexRoute,
            'restorePostRoute' => $restorePostRoute,
        ]);
    }

    /**
     * Restaura uno o todos los registros eliminados (SoftDeletes) soportando AJAX y POST tradicional.
     */
    public static function handleMakeRestore(
        Request $request,
        string $modelClass,
        string $indexRoute,
        string $entityLabel = 'Registro',
        $routeId = null
    ) {
        $restoreAll = (bool) $request->input('restore_all');
        $id = $routeId ?: ($request->input('id') ?: $request->route('id'));

        try {
            if ($restoreAll) {
                $count = $modelClass::onlyTrashed()->count();
                $modelClass::onlyTrashed()->restore();
                $msg = "Se restauraron {$count} registro(s) en {$entityLabel}.";
            } elseif ($id !== null && $id !== '') {
                $record = $modelClass::onlyTrashed()->where('id', $id)->first();
                if (!$record) {
                    $record = $modelClass::onlyTrashed()->where('slug', $id)->first();
                }
                if (!$record) {
                    $msg = 'No se encontró el registro eliminado para restaurar.';
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['success' => false, 'message' => $msg], 404);
                    }
                    return redirect()->route($indexRoute)->with('error', $msg);
                }
                $record->restore();
                $msg = "{$entityLabel} restaurado correctamente.";
            } else {
                // Compatibilidad si se invocó sin ID: restaurar todos o informar
                $msg = 'Selecciona un registro específico para restaurar.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return redirect()->route($indexRoute)->with('error', $msg);
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $msg], 200);
            }

            if (function_exists('alert')) {
                alert()->success('Éxito', $msg);
            }
            return redirect()->route($indexRoute)->with('success', $msg);
        } catch (\Throwable $e) {
            $err = 'No fue posible restaurar el registro: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $err], 500);
            }
            return redirect()->route($indexRoute)->with('error', $err);
        }
    }
}
