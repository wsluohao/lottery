<?php
// +----------------------------------------------------------------------
// | 配置文件
// +----------------------------------------------------------------------

return [
    // 应用名称
    'app_name' => 'lottery-api',
    
    // 应用调试模式
    'app_debug' => true,
    
    // 应用Trace
    'app_trace' => false,
    
    // 域名部署
    'url_domain_deploy' => false,
    
    // 域名根
    'url_domain_root' => '',
    
    // 是否开启路由延迟解析
    'url_lazy_route' => false,
    
    // 是否强制使用路由
    'url_route_must' => false,
    
    // 路由配置文件
    'route_config_file' => 'route',
    
    // 路由完全匹配
    'url_route_complete_match' => false,
    
    // 是否去除URL最后的斜线
    'remove_slash' => false,
    
    // 默认的路由变量规则
    'default_route_pattern' => '[\w\.]+',
    
    // 默认AJAX 数据返回格式
    'default_ajax_return' => 'json',
    
    // 默认jsonp格式返回的处理方法
    'default_jsonp_handler' => 'jsonpReturn',
    
    // 默认jsonp处理方法
    'var_jsonp_handler' => 'callback',
    
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',
    
    // 是否开启多语言
    'lang_switch_on' => false,
    
    // 默认语言
    'default_lang' => 'zh-cn',
    
    // 应用类库后缀
    'app_suffix' => false,
    
    // 控制器类后缀
    'controller_suffix' => false,
    
    // 缓存类库后缀
    'cache_suffix' => false,
    
    // 模型类库后缀
    'model_suffix' => false,
    
    // 服务类库后缀
    'service_suffix' => false,
    
    // 流程相关配置
    'url_convert' => true,
    
    // pathinfo分隔符
    'pathinfo_depr' => '/',
    
    // URL伪静态后缀
    'url_html_suffix' => 'html',
    
    // URL普通方式参数 用于自动生成
    'url_common_param' => false,
    
    // 是否开启路由缓存
    'url_route_cache' => true,
    
    // 路由缓存路径
    'route_check_cache' => [],
    
    // 路由检测层
    'route_check_layer' => 'middleware',
    
    // 路由完整匹配
    'route_complete_match' => false,
    
    // 是否去除URL最后的斜线
    'remove_slash' => false,
    
    // 默认的路由变量规则
    'default_route_pattern' => '[\w\.]+',
    
    // 验证器类库后缀
    'validate_suffix' => 'Validate',
    
    // 异常处理handle类
    'exception_handle' => 'app\exception\Http',
    
    // 错误显示信息
    'error_message' => '页面错误！请稍后重试！',
    
    // 显示错误信息
    'show_error_msg' => true,
    
    // 偏移时间
    'time_zone' => 'PRC',
    
    // 日志等级
    'log_level' => ['error'],
    
    // 日志通道
    'log_channels' => [
        'file' => [
            'type' => 'File',
            'path' => runtime_path('log/'),
            'level' => ['error'],
        ],
    ],
];
