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
        return new LengthAwarePaginator($items->forPage($page, $perPage), $total_group, $perPage, $page, $options);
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
            if (!in_array($val[$key], $key_array)) {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            $i++;
        }
        return $temp_array;
    }
}
