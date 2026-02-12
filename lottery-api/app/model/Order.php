<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 订单模型
 */
class Order extends Model
{
    protected $table = 'lottery_order';
    
    protected $type = [
        'id' => 'integer',
        'user_id' => 'integer',
        'multiple' => 'integer',
        'count' => 'integer',
        'use_gold' => 'integer',
        'status' => 'integer',
    ];
    
    protected $json = ['bet_content'];
    
    // 关联用户
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    // 状态文本
    public function getStatusTextAttr($value, $data)
    {
        $status = [
            0 => '待开奖',
            1 => '已中奖',
            2 => '未中奖',
            3 => '已撤单',
            4 => '已退款'
        ];
        return $status[$data['status']] ?? '未知';
    }
}
