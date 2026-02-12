<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 竞彩投注项模型
 */
class MatchBet extends Model
{
    protected $table = 'lottery_match_bet';
    
    protected $type = [
        'id' => 'integer',
        'status' => 'integer',
    ];
}
