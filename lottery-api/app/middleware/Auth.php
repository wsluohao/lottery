<?php
declare(strict_types=1);

namespace app\middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\Response;

class Auth
{
    // 不需要验证的路由
    protected $except = [
        'api/user/login',
        'api/user/register',
        'api/user/wechatLogin',
        'api/common/health',
        'api/common/config',
    ];

    public function handle($request, \Closure $next)
    {
        // 检查是否需要验证
        $path = $request->pathinfo();
        foreach ($this->except as $route) {
            if (strpos($path, $route) !== false) {
                return $next($request);
            }
        }

        // 获取token
        $token = $request->header('Authorization');
        if (!$token) {
            return json(['code' => 401, 'msg' => '未登录', 'data' => []]);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            // 从数据库读取JWT密钥
            $key = \app\model\Config::getValue('jwt_key', 'default_jwt_secret_change_me');
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            
            // 验证用户状态
            $userId = $decoded->user_id ?? 0;
            $user = \app\model\User::where('id', $userId)->find();
            
            if (!$user) {
                return json(['code' => 401, 'msg' => '用户不存在', 'data' => []]);
            }
            
            if ($user['status'] != 1) {
                return json(['code' => 401, 'msg' => '账户已禁用', 'data' => []]);
            }

            // 将用户信息注入请求
            $request->userId = $userId;
            $request->user = $user->toArray();

            return $next($request);
        } catch (\Exception $e) {
            return json(['code' => 401, 'msg' => '登录已过期', 'data' => []]);
        }
    }
}
