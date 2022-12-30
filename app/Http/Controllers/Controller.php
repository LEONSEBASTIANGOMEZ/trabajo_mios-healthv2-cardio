<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Traits\ApiResponse;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Factory;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests, ApiResponse;

     /**
     * The function generates a pagination using arrays.
     */
    public function paginateTwo($items, $perPage = 5, $page = null, $options = [],$total_items = null)
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);

        $total_group = ($total_items) ? $total_items : $items->count() ;
        $valid  = $items->forPage($page, $perPage);

        if ($valid->count() == 0 ) {
            return new Paginator($items, $perPage); //se genero un error al tener un array de 2 posiciones, se soluciona con Paginator
        }else {
            return new LengthAwarePaginator($valid, $total_group, $perPage, $page, $options);
        }
    }
    /**
     * Eliminar registros innecesarios masivamente
     */
    public function deleteProtectedWith($data, $key_delete)
    {
        foreach ($key_delete as $key) {

            unset($data[$key]);
        }
        return $data;
    }
    /**
     * Array unique  multidimensional usando una llave
     */
    function unique_multidim_array($array, $key) {
        $temp_array = array();
        $i = 0;
        $key_array = array();

        foreach($array as $val) {
            //print_r($val);
            if (isset($val[$key]) && !in_array($val[$key], $key_array)) {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            $i++;
        }
        return $temp_array;
    }
    /**
     * Almacena un archivo en el storage
     * @param string $path
     * @param $file
     * @param null $newName
     * @return \stdClass
     */
    public static function saveFileInStorageNative(string $path, $file, $newName = null): \stdClass
    {
        $result = new \stdClass();
        // archivos - create subfolder in public folder
        $storagePath = storage_path("app/public/{$path}");
        if (!file_exists($storagePath)) mkdir($storagePath, 0775, true);



       $fullName = $file['name'];
        $size = $file['size'];
        $tipo = $file['type'];
        $tmp_name = $file['tmp_name'];



       $trozos = explode(".", $fullName);
        $extension = end($trozos);



       if(!$extension or !isset($trozos[1])){
            $trozos = explode("/", $tipo);
            $extension = end($trozos);
        }




        $unCleanName = explode('.' . $extension, $fullName)[0];
        $cleanName = Controller::cleanString($unCleanName);
        $fileName = !isset($newName) ? "{$cleanName}.{$extension}" : $newName;
        $nameFile = time() . '-' . $fileName;



       if ($fullName && move_uploaded_file($tmp_name,$storagePath.$nameFile)){
             $result->name = $nameFile;
             $result->cleanName = $fileName;
             $result->storagePath = $storagePath;
             $result->path = $path;
             $result->fullPath = $path . '/' . $nameFile;
             $result->storageFullPath = storage_path('app/public/'.$result->fullPath);
             return $result;
        }else{
             $result->name = "";
             $result->cleanName = "";
             $result->storagePath = $storagePath;
             $result->path = "";
             $result->fullPath = "";
             $result->storageFullPath = "";
             return $result;
        }


    }
    /**
     * Limpia un cadena de caracteres especiales u otros
     * @param $string
     * @return array|string|string[]|null
     */
    public static function cleanString($string)
    {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
        $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
        return preg_replace('/-+/', '-', $string); // Replaces multiple hyphens with single one.
    }
}
