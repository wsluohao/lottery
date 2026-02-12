<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 用户金币记录模型
 */
class UserGoldLog extends Model
{
    protected $table = 'lottery_user_gold_log';
    
    protected $type = [
        'id' => 'integer',
        'user_id' => 'integer',
        'gold' => 'integer',
        'balance' => 'integer',
        'type' => 'integer',
    ];
    
    // 类型常量
    const TYPE_SIGN = 1;          // 签到
    const TYPE_SHARE = 2;         // 分享
    const TYPE_INVITE = 3;        // 邀请
    const TYPE_AD = 4;            // 看广告
    const TYPE_EXCHANGE = 5;      // 金币兑换
    const TYPE_BET = 6;           // 投注消耗
    
    // 关联用户
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
