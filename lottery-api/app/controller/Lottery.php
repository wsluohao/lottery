<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\Lottery;
use app\model\Period;
use think\facade\Db;

class Lottery extends BaseController
{
    /**
     * 获取彩种列表
     */
    public function list()
    {
        $category = $this->request->get('category', '');
        
        $where = [];
        if ($category) {
            $where[] = ['category', '=', $category];
        }
        $where[] = ['status', '=', 1];
        
        $list = Lottery::where($where)
            ->order('sort', 'desc')
            ->select()
            ->toArray();
        
        // 获取各彩种当前期号
        foreach ($list as &$item) {
            $period = Period::where('lottery_code', $item['code'])
                ->where('status', 0)
                ->order('id', 'desc')
                ->find();
            
            $item['current_period'] = $period ? $period['period'] : '';
            $item['bet_end_time'] = $period ? $period['bet_end_time'] : '';
        }
        
        return $this->success([
            'list' => $list,
            'categories' => ['时时彩', '快三', '11选5', 'PK10', '竞彩足球', '竞彩篮球']
        ]);
    }
    
    /**
     * 获取彩种详情
     */
    public function detail()
    {
        $code = $this->request->param('code', '');
        
        $lottery = Lottery::where('code', $code)->find();
        if (!$lottery) {
            return $this->error('彩种不存在');
        }
        
        // 获取玩法列表
        $playMethods = \app\model\PlayMethod::where('lottery_code', $code)
            ->where('status', 1)
            ->order('sort', 'desc')
            ->select()
            ->toArray();
        
        return $this->success([
            'lottery' => $lottery,
            'play_methods' => $playMethods
        ]);
    }
    
    /**
     * 获取期号信息
     */
    public function getPeriod()
    {
        $code = $this->request->param('code', '');
        
        // 获取当前期
        $current = Period::where('lottery_code', $code)
            ->where('status', 0)
            ->order('id', 'desc')
            ->find();
        
        // 获取最近10期开奖
        $history = Period::where('lottery_code', $code)
            ->where('status', 1)
            ->order('id', 'desc')
            ->limit(10)
            ->select()
            ->toArray();
        
        return $this->success([
            'current' => $current,
            'history' => $history
        ]);
    }
    
    /**
     * 获取开奖结果
     */
    public function getResult()
    {
        $code = $this->request->param('code', '');
        
        $results = Period::where('lottery_code', $code)
            ->where('status', 1)
            ->order('id', 'desc')
            ->limit(20)
            ->select()
            ->toArray();
        
        return $this->success([
            'list' => $results
        ]);
    }
    
    /**
     * 获取开奖号码（用于前端展示）
     */
    public function getOpenCode()
    {
        $code = $this->request->param('code', '');
        
        $period = Period::where('lottery_code', $code)
            ->where('status', 1)
            ->order('id', 'desc')
            ->find();
        
        if (!$period || !$period['open_code']) {
            return $this->success([
                'open_code' => '',
                'period' => '',
                'time' => ''
            ]);
        }
        
        return $this->success([
            'open_code' => $period['open_code'],
            'period' => $period['period'],
            'open_time' => $period['open_time']
        ]);
    }
}
