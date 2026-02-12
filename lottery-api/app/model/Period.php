<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 期号模型
 */
class Period extends Model
{
    protected $table = 'lottery_period';
    
    protected $type = [
        'id' => 'integer',
        'status' => 'integer',
    ];
    
    // 关联彩种
    public function lottery()
    {
        return $this->belongsTo(Lottery::class, 'lottery_code', 'code');
    }
}
