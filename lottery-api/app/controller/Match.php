<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\Match;
use app\model\MatchBet;
use app\model\MatchOrder;
use app\model\Lottery;
use think\facade\Db;

class Match extends BaseController
{
    /**
     * 获取赛事列表
     */
    public function list()
    {
        $sportType = (int)$this->request->get('sport_type', 1); // 1足球,2篮球
        $date = $this->request->get('date', date('Y-m-d'));
        
        $where = [
            ['sport_type', '=', $sportType],
            ['status', '<', 3]
        ];
        
        if ($date) {
            $where[] = ['match_time', 'like', $date . '%'];
        }
        
        $list = Match::where($where)
            ->order('match_time', 'asc')
            ->select()
            ->toArray();
        
        // 获取各赛事的投注项
        foreach ($list as &$item) {
            $bets = MatchBet::where('match_id', $item['match_id'])
                ->where('status', 1)
                ->select()
                ->toArray();
            
            $item['bets'] = $bets;
        }
        
        return $this->success([
            'list' => $list,
            'sport_type' => $sportType,
            'date' => $date
        ]);
    }
    
    /**
     * 获取赛事详情
     */
    public function detail()
    {
        $matchId = $this->request->param('id', '');
        
        $match = Match::where('match_id', $matchId)->find();
        if (!$match) {
            return $this->error('赛事不存在');
        }
        
        $bets = MatchBet::where('match_id', $matchId)
            ->where('status', 1)
            ->select()
            ->toArray();
        
        // 按投注类型分组
        $betGroups = [];
        foreach ($bets as $bet) {
            $type = $bet['bet_type'];
            if (!isset($betGroups[$type])) {
                $betGroups[$type] = [];
            }
            $betGroups[$type][] = $bet;
        }
        
        return $this->success([
            'match' => $match,
            'bet_groups' => $betGroups
        ]);
    }
    
    /**
     * 竞彩投注
     */
    public function bet()
    {
        $userId = $this->getUserId();
        
        $matchId = $this->request->post('match_id', '');
        $betType = $this->request->post('bet_type', '');
        $betOption = $this->request->post('bet_option', '');
        $betAmount = (float)$this->request->post('bet_amount', 0);
        $useGold = (int)$this->request->post('use_gold', 0);
        
        if (!$matchId || !$betType || !$betOption || $betAmount <= 0) {
            return $this->error('参数不完整');
        }
        
        // 获取赛事
        $match = Match::where('match_id', $matchId)->find();
        if (!$match) {
            return $this->error('赛事不存在');
        }
        
        if ($match['status'] != 0) {
            return $this->error('该赛事已停止投注');
        }
        
        // 获取投注项
        $bet = MatchBet::where('match_id', $matchId)
            ->where('bet_type', $betType)
            ->where('bet_option', $betOption)
            ->find();
        
        if (!$bet) {
            return $this->error('投注项不存在');
        }
        
        if ($bet['status'] != 1) {
            return $this->error('该投注项已停售');
        }
        
        // 检查用户余额
        $user = \app\model\User::where('id', $userId)->find();
        
        $goldAmount = 0;
        if ($useGold && $user['gold'] > 0) {
            $goldInRmb = $user['gold'];
            if ($goldInRmb >= $betAmount) {
                $goldAmount = $betAmount;
            } else {
                $goldAmount = $goldInRmb;
            }
        }
        
        $realAmount = $betAmount - $goldAmount;
        
        if ($realAmount > $user['balance']) {
            return $this->error('余额不足');
        }
        
        // 生成订单号
        $orderNo = 'M' . date('YmdHis') . mt_rand(1000, 9999);
        
        Db::startTrans();
        try {
            // 扣减金额
            if ($realAmount > 0) {
                $user->balance = $user['balance'] - $realAmount;
                $user->save();
            }
            
            if ($goldAmount > 0) {
                $user->gold = $user['gold'] - $goldAmount;
                $user->save();
                
                \app\model\UserGoldLog::create([
                    'user_id' => $userId,
                    'type' => 6,
                    'gold' => -$goldAmount * 33000,
                    'balance' => $user['gold'] * 33000,
                    'remark' => '竞彩投注消耗',
                    'order_no' => $orderNo
                ]);
            }
            
            // 创建订单
            MatchOrder::create([
                'order_no' => $orderNo,
                'user_id' => $userId,
                'sport_type' => $match['sport_type'],
                'match_id' => $matchId,
                'league_name' => $match['league_name'],
                'home_team' => $match['home_team'],
                'away_team' => $match['away_team'],
                'bet_type' => $betType,
                'bet_option' => $betOption,
                'handicap' => $bet['handicap'] ?? '',
                'odds' => $bet['odds'],
                'bet_amount' => $betAmount,
                'use_gold' => $useGold,
                'gold_amount' => $goldAmount,
                'real_amount' => $realAmount,
                'status' => 0
            ]);
            
            Db::commit();
            
            return $this->success([
                'order_no' => $orderNo,
                'bet_amount' => $betAmount,
                'potential_win' => $betAmount * $bet['odds']
            ], '投注成功');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('投注失败: ' . $e->getMessage());
        }
    }
    
    /**
     * 获取即时比分
     */
    public function score()
    {
        $matchId = $this->request->param('id', '');
        
        $match = Match::where('match_id', $matchId)->find();
        if (!$match) {
            return $this->error('赛事不存在');
        }
        
        return $this->success([
            'home_score' => $match['home_score'],
            'away_score' => $match['away_score'],
            'home_half_score' => $match['home_half_score'],
            'away_half_score' => $match['away_half_score'],
            'status' => $match['status'],
            'status_text' => $this->getStatusText($match['status'])
        ]);
    }
    
    private function getStatusText($status)
    {
        $texts = [
            0 => '未开赛',
            1 => '比赛中',
            2 => '已结束',
            3 => '已取消'
        ];
        return $texts[$status] ?? '未知';
    }
}
