<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 竞彩赛事模型
 */
class Match extends Model
{
    protected $table = 'lottery_match';
    
    protected $type = [
        'id' => 'integer',
        'sport_type' => 'integer',
        'status' => 'integer',
    ];
    
    // 状态文本
    public function getStatusTextAttr($value, $data)
    {
        $status = [
            0 => '未开赛',
            1 => '比赛中',
            2 => '已结束',
            3 => '已取消'
        ];
        return $status[$data['status']] ?? '未知';
    }
}
