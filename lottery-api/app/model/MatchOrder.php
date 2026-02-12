<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 竞彩订单模型
 */
class MatchOrder extends Model
{
    protected $table = 'lottery_match_order';
    
    protected $type = [
        'id' => 'integer',
        'user_id' => 'integer',
        'sport_type' => 'integer',
        'use_gold' => 'integer',
        'status' => 'integer',
    ];
    
    // 关联用户
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    // 状态文本
    public function getStatusTextAttr($value, $data)
    {
        $status = [
            0 => '待结算',
            1 => '已中奖',
            2 => '未中奖',
            3 => '取消',
            4 => '退款'
        ];
        return $status[$data['status']] ?? '未知';
    }
}
