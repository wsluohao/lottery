<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\MatchOrder;

class MatchOrder extends BaseController
{
    /**
     * 获取竞彩订单列表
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
        
        $list = MatchOrder::where($where)
            ->order('id', 'desc')
            ->page($page, $limit)
            ->select()
            ->toArray();
        
        $total = MatchOrder::where($where)->count();
        
        return $this->success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'limit' => $limit
        ]);
    }
}
