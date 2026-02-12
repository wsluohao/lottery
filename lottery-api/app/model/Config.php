<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 系统配置模型
 */
class Config extends Model
{
    protected $table = 'lottery_config';
    
    protected $type = [
        'id' => 'integer',
    ];
    
    /**
     * 获取配置值
     */
    public static function getValue($key, $default = '')
    {
        $config = self::where('key', $key)->find();
        return $config ? $config['value'] : $default;
    }
    
    /**
     * 获取布尔配置
     */
    public static function getBool($key, $default = false)
    {
        $value = self::getValue($key, $default);
        return in_array(strtolower($value), ['1', 'true', 'yes', 'on']);
    }
    
    /**
     * 获取数值配置
     */
    public static function getNumber($key, $default = 0)
    {
        $value = self::getValue($key, $default);
        return is_numeric($value) ? (float)$value : 0;
    }
}
