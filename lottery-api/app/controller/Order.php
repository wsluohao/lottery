<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\Order;
use app\model\Period;
use app\model\Lottery;
use think\facade\Db;

class Order extends BaseController
{
    /**
     * 创建订单
     */
    public function create()
    {
        $userId = $this->getUserId();
        
        $lotteryCode = $this->request->post('lottery_code', '');
        $period = $this->request->post('period', '');
        $playCode = $this->request->post('play_code', '');
        $playName = $this->request->post('play_name', '');
        $betContent = $this->request->post('bet_content', '');
        $multiple = (int)$this->request->post('multiple', 1);
        $useGold = (int)$this->request->post('use_gold', 0);
        
        if (!$lotteryCode || !$period || !$betContent) {
            return $this->error('参数不完整');
        }
        
        // 获取彩种信息
        $lottery = Lottery::where('code', $lotteryCode)->find();
        if (!$lottery) {
            return $this->error('彩种不存在');
        }
        
        // 获取期号信息
        $periodInfo = Period::where('lottery_code', $lotteryCode)
            ->where('period', $period)
            ->find();
        
        if (!$periodInfo) {
            return $this->error('期号不存在');
        }
        
        if ($periodInfo['status'] != 0) {
            return $this->error('该期已停止投注');
        }
        
        // 计算注数和金额
        $count = $this->calculateCount($lotteryCode, $playCode, $betContent);
        if ($count <= 0) {
            return $this->error('投注注数计算失败');
        }
        
        $unitPrice = 2.00;
        $totalAmount = $count * $unitPrice * $multiple;
        
        // 检查用户余额
        $user = \app\model\User::where('id', $userId)->find();
        
        $goldAmount = 0;
        if ($useGold && $user['gold'] > 0) {
            $goldInRmb = $user['gold'];
            if ($goldInRmb >= $totalAmount) {
                $goldAmount = $totalAmount;
            } else {
                $goldAmount = $goldInRmb;
            }
        }
        
        $realAmount = $totalAmount - $goldAmount;
        
        if ($realAmount > $user['balance']) {
            return $this->error('余额不足');
        }
        
        // 生成订单号
        $orderNo = 'L' . date('YmdHis') . mt_rand(1000, 9999);
        
        Db::startTrans();
        try {
            // 扣减余额
            if ($realAmount > 0) {
                $user->balance = $user['balance'] - $realAmount;
                $user->save();
            }
            
            // 扣减金币
            if ($goldAmount > 0) {
                $user->gold = $user['gold'] - $goldAmount;
                $user->save();
                
                // 记录金币消耗
                $goldRmb = $goldAmount * 33000;
                \app\model\UserGoldLog::create([
                    'user_id' => $userId,
                    'type' => 6,
                    'gold' => -$goldRmb,
                    'balance' => $user['gold'] * 33000,
                    'remark' => '投注消耗',
                    'order_no' => $orderNo
                ]);
            }
            
            // 创建订单
            Order::create([
                'order_no' => $orderNo,
                'user_id' => $userId,
                'lottery_code' => $lotteryCode,
                'lottery_name' => $lottery['name'],
                'period' => $period,
                'play_code' => $playCode,
                'play_name' => $playName,
                'bet_content' => json_encode($betContent),
                'multiple' => $multiple,
                'count' => $count,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'use_gold' => $useGold,
                'gold_amount' => $goldAmount,
                'real_amount' => $realAmount,
                'status' => 0
            ]);
            
            Db::commit();
            
            return $this->success([
                'order_no' => $orderNo,
                'total_amount' => $totalAmount,
                'count' => $count
            ], '投注成功');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('投注失败: ' . $e->getMessage());
        }
    }
    
    /**
     * 获取订单列表
     */
    public function list()
    {
        $userId = $this->getUserId();
        $page = (int)$this->request->get('page', 1);
        $limit = (int)$this->request->get('limit', 20);
        $status = $this->request->get('status', '');
        
        $where = [['user_id', '=', $userId]];
        if ($status !== '') {
            $where[] = ['status', '=', (int)$status];
        }
        
        $list = Order::where($where)
            ->order('id', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();
        
        $total = Order::where($where)->count();
        
        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ]);
    }
    
    /**
     * 获取订单详情
     */
    public function detail()
    {
        $userId = $this->getUserId();
        $id = (int)$this->request->param('id', 0);
        
        $order = Order::where('id', $id)
            ->where('user_id', $userId)
            ->find();
        
        if (!$order) {
            return $this->error('订单不存在');
        }
        
        return $this->success([
            'order' => $order
        ]);
    }
    
    /**
     * 撤单
     */
    public function cancel()
    {
        $userId = $this->getUserId();
        $id = (int)$this->request->param('id', 0);
        
        $order = Order::where('id', $id)
            ->where('user_id', $userId)
            ->find();
        
        if (!$order) {
            return $this->error('订单不存在');
        }
        
        if ($order['status'] != 0) {
            return $this->error('该订单不可撤单');
        }
        
        // 检查是否已过截止时间
        $period = Period::where('lottery_code', $order['lottery_code'])
            ->where('period', $order['period'])
            ->find();
        
        if ($period && strtotime($period['bet_end_time']) <= time()) {
            return $this->error('已过投注截止时间，无法撤单');
        }
        
        Db::startTrans();
        try {
            // 退还金额
            $user = \app\model\User::where('id', $userId)->find();
            
            if ($order['real_amount'] > 0) {
                $user->balance = $user['balance'] + $order['real_amount'];
                $user->save();
            }
            
            if ($order['gold_amount'] > 0) {
                $user->gold = $user['gold'] + $order['gold_amount'];
                $user->save();
                
                \app\model\UserGoldLog::create([
                    'user_id' => $userId,
                    'type' => 5,
                    'gold' => $order['gold_amount'] * 33000,
                    'balance' => $user['gold'] * 33000,
                    'remark' => '投注退还',
                    'order_no' => $order['order_no']
                ]);
            }
            
            $order->status = 3;
            $order->save();
            
            Db::commit();
            
            return $this->success([], '撤单成功');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('撤单失败');
        }
    }
    
    /**
     * 计算注数
     */
    private function calculateCount($lotteryCode, $playCode, $betContent)
    {
        $content = json_decode($betContent, true);
        if (!$content) {
            return 0;
        }
        
        // 根据不同彩种和玩法计算注数
        // 这里简化处理，实际需要根据玩法规则计算
        return 1;
    }
}
