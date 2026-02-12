/**
 * API 接口
 */
import request from './request.js'

// 健康检查
export const health = () => request.get('/health')

// 用户注册
export const register = (data) => request.post('/register', data)

// 用户登录
export const login = (data) => request.post('/login', data)

// 获取彩种列表
export const getLotteryList = () => request.get('/lottery/list')

// 获取开奖结果
export const getLotteryResult = (lotteryId) => request.get(`/lottery/result/${lotteryId}`)

// 下单投注
export const createOrder = (data) => request.post('/order/create', data)

// 获取订单列表
export const getOrderList = (params) => request.get('/order/list', params)

// 获取用户信息
export const getUserInfo = () => request.get('/user/info')

// 获取余额
export const getBalance = () => request.get('/user/balance')
