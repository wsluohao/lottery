<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 玩法模型
 */
class PlayMethod extends Model
{
    protected $table = 'lottery_play_method';
    
    protected $type = [
        'id' => 'integer',
        'status' => 'integer',
        'sort' => 'integer',
    ];
}
