<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\User;
use app\model\UserGoldLog;
use app\model\UserTask;
use think\facade\Db;

class Welfare extends BaseController
{
    /**
     * 获取福利中心首页数据
     */
    public function index()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 获取用户今日任务状态
        $tasks = [
            [
                'id' => 1,
                'type' => 'sign',
                'name' => '每日签到',
                'desc' => '随机获得100-500金币',
                'icon' => '📅',
                'status' => UserTask::where('user_id', $userId)
                    ->where('task_type', 1)
                    ->where('task_date', $today)
                    ->value('status') ?? 0
            ],
            [
                'id' => 2,
                'type' => 'share',
                'name' => '分享赚金币',
                'desc' => '分享给好友，获得200金币',
                'icon' => '📤',
                'status' => UserTask::where('user_id', $userId)
                    ->where('task_type', 2)
                    ->where('task_date', $today)
                    ->value('status') ?? 0
            ],
            [
                'id' => 3,
                'type' => 'invite',
                'name' => '邀请好友',
                'desc' => '邀请好友注册，获得1000金币',
                'icon' => '👥',
                'status' => 0  // 邀请无次数限制，状态单独判断
            ],
            [
                'id' => 4,
                'type' => 'ad',
                'name' => '看广告',
                'desc' => '看视频广告，随机获得50-200金币',
                'icon' => '📺',
                'status' => 0  // 广告可多次看
            ]
        ];
        
        // 获取用户金币
        $user = User::where('id', $userId)->find();
        
        // 获取金币记录
        $goldLogs = UserGoldLog::where('user_id', $userId)
            ->order('id', 'desc')
            ->limit(20)
            ->select()
            ->toArray();
        
        return $this->success([
            'gold' => $user['gold'],  // 已经是转换后的金币
            'gold_rmb' => $user['balance'],  // 可提现余额
            'gold_to_rmb_rate' => 33000,  // 兑换比例
            'tasks' => $tasks,
            'logs' => array_map(function($log) {
                return [
                    'type' => $log['type'],
                    'type_text' => $this->getTypeText($log['type']),
                    'gold' => $log['gold'],
                    'remark' => $log['remark'],
                    'created_at' => $log['created_at']
                ];
            }, $goldLogs)
        ]);
    }
    
    /**
     * 签到
     */
    public function sign()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 检查今日是否已签到
        $task = UserTask::where('user_id', $userId)
            ->where('task_type', 1)
            ->where('task_date', $today)
            ->find();
        
        if ($task && $task['status'] == 1) {
            return $this->error('今日已签到');
        }
        
        // 随机获得金币 100-500
        $gold = rand(100, 500);
        
        Db::startTrans();
        try {
            // 更新/创建签到记录
            if (!$task) {
                UserTask::create([
                    'user_id' => $userId,
                    'task_type' => 1,
                    'task_date' => $today,
                    'status' => 1,
                    'gold' => $gold
                ]);
            } else {
                $task->status = 1;
                $task->gold = $gold;
                $task->save();
            }
            
            // 更新用户金币
            $user = User::where('id', $userId)->find();
            $goldRmb = $gold / 33000;  // 转换为元存储
            $user->gold = $user['gold'] + $goldRmb;
            $user->save();
            
            // 记录金币流水
            UserGoldLog::create([
                'user_id' => $userId,
                'type' => 1,
                'gold' => $gold,
                'balance' => $user['gold'] * 33000,
                'remark' => '每日签到获得金币'
            ]);
            
            Db::commit();
            
            return $this->success([
                'gold' => $gold,
                'total_gold' => $user['gold'] * 33000
            ], '签到成功！');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('签到失败');
        }
    }
    
    /**
     * 分享
     */
    public function share()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 检查今日是否已分享
        $task = UserTask::where('user_id', $userId)
            ->where('task_type', 2)
            ->where('task_date', $today)
            ->find();
        
        if ($task && $task['status'] == 1) {
            return $this->error('今日已分享');
        }
        
        $gold = 200;
        
        Db::startTrans();
        try {
            if (!$task) {
                UserTask::create([
                    'user_id' => $userId,
                    'task_type' => 2,
                    'task_date' => $today,
                    'status' => 1,
                    'gold' => $gold
                ]);
            } else {
                $task->status = 1;
                $task->gold = $gold;
                $task->save();
            }
            
            $user = User::where('id', $userId)->find();
            $goldRmb = $gold / 33000;
            $user->gold = $user['gold'] + $goldRmb;
            $user->save();
            
            UserGoldLog::create([
                'user_id' => $userId,
                'type' => 2,
                'gold' => $gold,
                'balance' => $user['gold'] * 33000,
                'remark' => '分享获得金币'
            ]);
            
            Db::commit();
            
            return $this->success([
                'gold' => $gold
            ], '分享成功！');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('分享失败');
        }
    }
    
    /**
     * 邀请好友
     */
    public function invite()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 获取用户邀请码
        $user = User::where('id', $userId)->find();
        $inviteCode = $user['invite_code'];
        
        // 返回邀请信息，让前端处理
        return $this->success([
            'invite_code' => $inviteCode,
            'invite_url' => '/pages/login/register?invite_code=' . $inviteCode,
            'invite_gold' => 1000,
            'invite_count' => User::where('inviter_id', $userId)->count()
        ]);
    }
    
    /**
     * 领取邀请奖励（被邀请人注册后调用）
     */
    public function inviteReward()
    {
        $userId = $this->getUserId();
        
        // 检查是否已领取过邀请奖励
        $hasReward = UserGoldLog::where('user_id', $userId)
            ->where('type', 3)
            ->find();
        
        if ($hasReward) {
            return $this->error('您已领取过邀请奖励');
        }
        
        $gold = 1000;
        
        Db::startTrans();
        try {
            $user = User::where('id', $userId)->find();
            $goldRmb = $gold / 33000;
            $user->gold = $user['gold'] + $goldRmb;
            $user->save();
            
            UserGoldLog::create([
                'user_id' => $userId,
                'type' => 3,
                'gold' => $gold,
                'balance' => $user['gold'] * 33000,
                'remark' => '邀请奖励'
            ]);
            
            Db::commit();
            
            return $this->success([
                'gold' => $gold
            ], '邀请奖励已到账！');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('领取失败');
        }
    }
    
    /**
     * 看广告（前端调用，返回广告配置）
     */
    public function ad()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 检查今日看广告次数（限制5次）
        $adCount = UserTask::where('user_id', $userId)
            ->where('task_type', 4)
            ->where('task_date', $today)
            ->count();
        
        if ($adCount >= 5) {
            return $this->error('今日看广告次数已用完');
        }
        
        // 返回广告配置（穿山甲）
        return $this->success([
            'ad_count' => 5 - $adCount,
            'remaining' => 5 - $adCount,
            // 穿山甲广告配置
            'pangolin' => [
                'app_id' => 'your_pangolin_app_id',
                'pos_id' => 'your_pos_id'
            ]
        ]);
    }
    
    /**
     * 广告观看完成（前端回调）
     */
    public function adComplete()
    {
        $userId = $this->getUserId();
        $today = date('Y-m-d');
        
        // 检查今日看广告次数
        $adCount = UserTask::where('user_id', $userId)
            ->where('task_type', 4)
            ->where('task_date', $today)
            ->count();
        
        if ($adCount >= 5) {
            return $this->error('今日看广告次数已用完');
        }
        
        // 随机获得金币 50-200
        $gold = rand(50, 200);
        
        Db::startTrans();
        try {
            UserTask::create([
                'user_id' => $userId,
                'task_type' => 4,
                'task_date' => $today,
                'status' => 1,
                'gold' => $gold
            ]);
            
            $user = User::where('id', $userId)->find();
            $goldRmb = $gold / 33000;
            $user->gold = $user['gold'] + $goldRmb;
            $user->save();
            
            UserGoldLog::create([
                'user_id' => $userId,
                'type' => 4,
                'gold' => $gold,
                'balance' => $user['gold'] * 33000,
                'remark' => '看广告获得金币'
            ]);
            
            Db::commit();
            
            return $this->success([
                'gold' => $gold
            ], '金币已到账！');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('领取失败');
        }
    }
    
    /**
     * 金币兑换彩票
     */
    public function exchange()
    {
        $userId = $this->getUserId();
        $gold = (int)$this->request->post('gold', 0);
        
        if ($gold < 33000 || $gold % 33000 != 0) {
            return $this->error('金币必须是33000的倍数');
        }
        
        $rmb = $gold / 33000;
        
        Db::startTrans();
        try {
            $user = User::where('id', $userId)->find();
            $userGold = $user['gold'] * 33000;
            
            if ($gold > $userGold) {
                return $this->error('金币不足');
            }
            
            $user->gold = ($userGold - $gold) / 33000;
            $user->balance = $user['balance'] + $rmb;
            $user->save();
            
            UserGoldLog::create([
                'user_id' => $userId,
                'type' => 5,
                'gold' => -$gold,
                'balance' => $user['gold'] * 33000,
                'remark' => '金币兑换余额，金币消耗' . $gold
            ]);
            
            Db::commit();
            
            return $this->success([
                'gold' => $gold,
                'rmb' => $rmb,
                'balance' => $user['balance']
            ], '兑换成功！');
        } catch (\Exception $e) {
            Db::rollback();
            return $this->error('兑换失败');
        }
    }
    
    /**
     * 获取金币记录
     */
    public function goldLogs()
    {
        $userId = $this->getUserId();
        $page = (int)$this->request->get('page', 1);
        $limit = (int)$this->request->get('limit', 20);
        
        $logs = UserGoldLog::where('user_id', $userId)
            ->order('id', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();
        
        return $this->success([
            'list' => array_map(function($log) {
                return [
                    'type' => $log['type'],
                    'type_text' => $this->getTypeText($log['type']),
                    'gold' => $log['gold'],
                    'remark' => $log['remark'],
                    'created_at' => $log['created_at']
                ];
            }, $logs)
        ]);
    }
    
    /**
     * 获取类型文本
     */
    private function getTypeText($type)
    {
        $types = [
            1 => '签到',
            2 => '分享',
            3 => '邀请',
            4 => '看广告',
            5 => '金币兑换',
            6 => '投注消耗'
        ];
        return $types[$type] ?? '未知';
    }
}
