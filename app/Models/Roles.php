<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Roles extends Model
{
    use SoftDeletes;
    protected $table = "roles";

    protected $fillable= [
        'name'
    ];

    protected static function get_role_use($user_id)
    {
        try {

            $info = \DB::table('role_users')
            ->select(
                'role_id',
                'campaign_id',
                'roles.name as role_name',
                'campaigns.name as campaign_name'
            )
            ->join('roles', 'role_users.role_id', '=', 'roles.id')
            ->join('campaigns', 'role_users.campaign_id', '=', 'campaigns.id')
            ->where('user_id',$user_id)
            ->get()->toArray();

            return $info;
        } catch (\Throwable $th) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }

}
