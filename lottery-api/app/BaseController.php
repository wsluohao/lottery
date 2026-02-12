<?php
declare(strict_types=1);

namespace app;

use think\App;
use think\Response;

/**
 * 应用基础类
 */
abstract class BaseController
{
    /**
     * 应用实例
     * @var App
     */
    protected $app;

    /**
     * 当前请求
     * @var \think\Request
     */
    protected $request;

    /**
     * 当前控制器名
     * @var string
     */
    protected $controller = '';

    /**
     * 当前方法名
     * @var string
     */
    protected $action = '';

    /**
     * 布局模板
     * @var string
     */
    protected $layout = false;

    /**
     * 视图类实例
     * @var \think\View
     */
    protected $view;

    /**
     * 验证失败是否抛出异常
     * @var bool
     */
    protected $failException = false;

    /**
     * 是否批量验证
     * @var bool
     */
    protected $batchValidate = false;

    /**
     * 前置操作方法列表
     * @var array
     */
    protected $beforeActionList = [];

    /**
     * 构造方法
     * @param App $app
     */
    public function __construct(App $app)
    {
        $this->app = $app;
        $this->request = $this->app->request;
        $this->controller = $this->request->controller();
        $this->action = $this->request->action();

        // 初始化
        $this->initialize();

        // 前置操作
        $this->beforeAction();
    }

    /**
     * 初始化
     */
    protected function initialize(): void
    {}

    /**
     * 前置操作
     */
    protected function beforeAction(): void
    {
        foreach ($this->beforeActionList as $method => $options) {
            if (is_string($options)) {
                $options = ['only' => [$options]];
            }

            if (isset($options['only']) && !in_array($this->action, (array)$options['only'])) {
                continue;
            }

            if (isset($options['except']) && in_array($this->action, (array)$options['except'])) {
                continue;
            }

            $this->$method();
        }
    }

    /**
     * 输出成功
     * @param mixed $data
     * @param string $msg
     * @param int $code
     * @return Response
     */
    protected function success($data = [], string $msg = 'success', int $code = 0): Response
    {
        return json([
            'code' => $code,
            'msg' => $msg,
            'data' => $data
        ]);
    }

    /**
     * 输出错误
     * @param string $msg
     * @param int $code
     * @param mixed $data
     * @return Response
     */
    protected function error(string $msg = 'error', int $code = 1, $data = []): Response
    {
        return json([
            'code' => $code,
            'msg' => $msg,
            'data' => $data
        ]);
    }

    /**
     * 获取用户ID
     * @return int|null
     */
    protected function getUserId(): ?int
    {
        return $this->request->userId ?? null;
    }

    /**
     * 获取用户信息
     * @return array|null
     */
    protected function getUser(): ?array
    {
        return $this->request->user ?? null;
    }
}
