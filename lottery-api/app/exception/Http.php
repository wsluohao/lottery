<?php
declare(strict_types=1);

namespace app\exception;

use think\App;
use think\exception\HttpException;

/**
 * 异常处理类
 */
class Http
{
    public function handle(\Throwable $e)
    {
        // 记录日志
        trace($e->getMessage(), 'error');

        // 开发模式显示详细错误
        if (App::getInstance()->isDebug()) {
            return json([
                'code' => 500,
                'msg' => $e->getMessage(),
                'data' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]
            ]);
        }

        return json([
            'code' => 500,
            'msg' => '服务器错误',
            'data' => []
        ], 500);
    }
}
