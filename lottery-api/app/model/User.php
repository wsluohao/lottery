<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 用户模型
 */
class User extends Model
{
    protected $table = 'lottery_user';
    
    protected $type = [
        'id' => 'integer',
        'balance' => 'float',
        'gold' => 'integer',
        'status' => 'integer',
    ];
    
    // 隐藏字段
    protected $hidden = ['password'];
    
    // 获取器
    public function getAvatarAttr($value)
    {
        return $value ?: '/static/images/default_avatar.png';
    }
    
    public function getGoldAttr($value)
    {
        // 返回金币，元转金币
        return (int)($value * 33000);
    }
    
    // 设置器
    public function setPasswordAttr($value)
    {
        return password_hash($value, PASSWORD_DEFAULT);
    }
    
    // 关联金币记录
    public function goldRecords()
    {
        return $this->hasMany(UserGoldLog::class, 'user_id');
    }
    
    // 关联订单
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}
