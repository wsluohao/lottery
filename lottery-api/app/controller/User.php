<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\model\User;
use Firebase\JWT\JWT;
use think\facade\Db;

class User extends BaseController
{
    /**
     * 用户注册
     */
    public function register()
    {
        $mobile = $this->request->post('mobile', '');
        $password = $this->request->post('password', '');
        $inviteCode = $this->request->post('invite_code', '');
        
        if (!$mobile || !$password) {
            return $this->error('参数不完整');
        }
        
        if (strlen($mobile) != 11 || !is_numeric($mobile)) {
            return $this->error('手机号格式错误');
        }
        
        if (strlen($password) < 6) {
            return $this->error('密码至少6位');
        }
        
        // 检查手机号是否已注册
        if (User::where('mobile', $mobile)->find()) {
            return $this->error('手机号已注册');
        }
        
        // 生成邀请码
        $inviteCode = substr(md5($mobile . time()), 0, 8);
        
        // 查找邀请人
        $inviterId = null;
        if ($inviteCode) {
            $inviter = User::where('invite_code', $inviteCode)->find();
            $inviterId = $inviter ? $inviter['id'] : null;
        }
        
        $user = User::create([
            'mobile' => $mobile,
            'password' => $password,
            'nickname' => '用户' . substr($mobile, -4),
            'invite_code' => $inviteCode,
            'inviter_id' => $inviterId,
            'last_login_time' => date('Y-m-d H:i:s')
        ]);
        
        // 生成token
        $token = $this->generateToken($user);
        
        return $this->success([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'mobile' => $user['mobile'],
                'nickname' => $user['nickname'],
                'balance' => $user['balance'],
                'gold' => $user['gold']
            ]
        ], '注册成功');
    }
    
    /**
     * 用户登录
     */
    public function login()
    {
        $mobile = $this->request->post('mobile', '');
        $password = $this->request->post('password', '');
        
        if (!$mobile || !$password) {
            return $this->error('参数不完整');
        }
        
        $user = User::where('mobile', $mobile)->find();
        
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        if (!password_verify($password, $user['password'])) {
            return $this->error('密码错误');
        }
        
        if ($user['status'] != 1) {
            return $this->error('账户已禁用');
        }
        
        // 更新登录时间
        $user->last_login_time = date('Y-m-d H:i:s');
        $user->save();
        
        // 生成token
        $token = $this->generateToken($user);
        
        return $this->success([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'mobile' => $user['mobile'],
                'nickname' => $user['nickname'],
                'avatar' => $user['avatar'],
                'balance' => $user['balance'],
                'gold' => $user['gold'],
                'vip_level' => $user['vip_level']
            ]
        ], '登录成功');
    }
    
    /**
     * 获取用户信息
     */
    public function info()
    {
        $userId = $this->getUserId();
        $user = User::where('id', $userId)->find();
        
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        return $this->success([
            'id' => $user['id'],
            'mobile' => $user['mobile'],
            'nickname' => $user['nickname'],
            'avatar' => $user['avatar'],
            'balance' => $user['balance'],
            'gold' => $user['gold'],
            'total_deposit' => $user['total_deposit'] ?? '0.00',
            'total_win' => $user['total_win'] ?? '0.00',
            'vip_level' => $user['vip_level'],
            'invite_code' => $user['invite_code']
        ]);
    }
    
    /**
     * 获取用户余额
     */
    public function balance()
    {
        $userId = $this->getUserId();
        $user = User::where('id', $userId)->find();
        
        if (!$user) {
            return $this->error('用户不存在');
        }
        
        return $this->success([
            'balance' => $user['balance'],
            'gold' => $user['gold']
        ]);
    }
    
    /**
     * 生成JWT Token
     */
    private function generateToken($user)
    {
        // 从数据库读取JWT配置
        $key = \app\model\Config::getValue('jwt_key', 'default_jwt_secret_change_me');
        $expire = (int)\app\model\Config::getValue('jwt_expire', 604800); // 默认7天
        $now = time();
        
        $payload = [
            'iss' => 'lottery',
            'sub' => $user['id'],
            'iat' => $now,
            'exp' => $now + $expire
        ];
        
        return JWT::encode($payload, $key, 'HS256');
    }
}
