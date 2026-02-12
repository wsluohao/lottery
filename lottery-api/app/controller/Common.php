<?php
declare(strict_types=1);

namespace app\controller;

use think\Response;

class Common
{
    /**
     * 健康检查
     */
    public function health(): Response
    {
        return json([
            'code' => 0,
            'message' => 'success',
            'data' => [
                'status' => 'ok',
                'version' => '1.0.0',
                'time' => date('Y-m-d H:i:s')
            ]
        ]);
    }
    
    /**
     * 获取配置
     */
    public function config()
    {
        $key = $this->request->get('key', '');
        
        if (!$key) {
            return json([
                'code' => 1,
                'msg' => '缺少配置键'
            ]);
        }
        
        $config = \app\model\Config::where('key', $key)->find();
        
        if (!$config) {
            return json([
                'code' => 1,
                'msg' => '配置不存在'
            ]);
        }
        
        return json([
            'code' => 0,
            'data' => [
                'key' => $key,
                'value' => $config['value']
            ]
        ]);
    }
}
