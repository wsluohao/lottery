<?php
// +----------------------------------------------------------------------
// | 路由配置
// +----------------------------------------------------------------------

use think\facade\Route;

Route::group('api', function () {
    
    // 公共接口
    Route::group('common', function () {
        Route::get('health', 'common/health');
    });
    
    // 用户相关
    Route::group('user', function () {
        Route::post('register', 'user/register');
        Route::post('login', 'user/login');
        Route::get('info', 'user/info');
        Route::get('balance', 'user/balance');
    });
    
    // 彩票相关
    Route::group('lottery', function () {
        Route::get('list', 'lottery/list');
        Route::get('period/:code', 'lottery/getPeriod');
        Route::get('result/:code', 'lottery/getResult');
    });
    
    // 订单相关
    Route::group('order', function () {
        Route::post('create', 'order/create');
        Route::get('list', 'order/list');
        Route::get(':id', 'order/detail');
    });
    
    // 竞彩相关
    Route::group('match', function () {
        Route::get('list', 'match/list');
        Route::get(':id', 'match/detail');
        Route::post('bet', 'match/bet');
    });
    
    // 竞彩订单
    Route::group('match-order', function () {
        Route::get('list', 'matchOrder/list');
    });
    
    // 福利中心
    Route::group('welfare', function () {
        Route::get('index', 'welfare/index');
        Route::post('sign', 'welfare/sign');
        Route::post('share', 'welfare/share');
        Route::get('invite', 'welfare/invite');
        Route::post('invite-reward', 'welfare/inviteReward');
        Route::get('ad', 'welfare/ad');
        Route::post('ad-complete', 'welfare/adComplete');
        Route::post('exchange', 'welfare/exchange');
        Route::get('logs', 'welfare/goldLogs');
    });
    
    // 充值
    Route::group('recharge', function () {
        Route::post('create', 'recharge/create');
        Route::get('notify', 'recharge/notify');
    });
    
    // 提现
    Route::group('withdraw', function () {
        Route::post('apply', 'withdraw/apply');
        Route::get('list', 'withdraw/list');
    });
    
})->prefix('api/')->middleware([
    \app\middleware\Auth::class
]);
