<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 彩种模型
 */
class Lottery extends Model
{
    protected $table = 'lottery_lottery';
    
    protected $type = [
        'id' => 'integer',
        'status' => 'integer',
        'sort' => 'integer',
    ];
}
