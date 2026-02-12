<template>
  <view class="welfare-container">
    <!-- 头部金币展示 -->
    <view class="header">
      <view class="gold-card">
        <view class="gold-info">
          <text class="label">我的金币</text>
          <text class="gold-value">{{ gold }}</text>
          <text class="gold-tips">≈ ¥{{ (gold / 33000).toFixed(2) }}</text>
        </view>
        <view class="exchange-btn" @click="showExchangePopup = true">
          金币兑换
        </view>
      </view>
      <view class="quick-tips">
        <text class="tips-item" @click="toExchangeExplain">金币说明 ></text>
        <text class="tips-item" @click="toGoldLogs">金币明细 ></text>
      </view>
    </view>
    
    <!-- 任务列表 -->
    <view class="section">
      <view class="section-header">
        <text class="title">💰 赚金币</text>
      </view>
      
      <view class="task-list">
        <view class="task-item" v-for="task in tasks" :key="task.id">
          <view class="task-left">
            <text class="task-icon">{{ task.icon }}</text>
            <view class="task-info">
              <text class="task-name">{{ task.name }}</text>
              <text class="task-desc">{{ task.desc }}</text>
            </view>
          </view>
          <view class="task-right">
            <text class="task-gold">+{{ task.gold }}金币</text>
            <view 
              class="task-btn" 
              :class="{ disabled: task.status === 1 }"
              @click="handleTask(task)"
            >
              {{ task.status === 1 ? '已完成' : '去完成' }}
            </view>
          </view>
        </view>
      </view>
    </view>
    
    <!-- 赚钱攻略 -->
    <view class="section">
      <view class="section-header">
        <text class="title">📖 赚钱攻略</text>
      </view>
      <view class="strategy-list">
        <view class="strategy-item" @click="toInvite">
          <text class="strategy-icon">👥</text>
          <text class="strategy-name">邀请好友</text>
          <text class="strategy-desc">邀请立赚1000金币</text>
        </view>
        <view class="strategy-item" @click="toSign">
          <text class="strategy-icon">📅</text>
          <text class="strategy-name">每日签到</text>
          <text class="strategy-desc">天天领金币</text>
        </view>
        <view class="strategy-item" @click="toShare">
          <text class="strategy-icon">📤</text>
          <text class="strategy-name">分享赚金币</text>
          <text class="strategy-desc">分享一次赚200</text>
        </view>
        <view class="strategy-item" @click="toAd">
          <text class="strategy-icon">📺</text>
          <text class="strategy-name">看广告</text>
          <text class="strategy-desc">视频广告赚金币</text>
        </view>
      </view>
    </view>
    
    <!-- 金币兑换弹窗 -->
    <view class="popup-mask" v-if="showExchangePopup" @click="showExchangePopup = false"></view>
    <view class="exchange-popup" :class="{ show: showExchangePopup }">
      <view class="popup-header">
        <text class="popup-title">金币兑换</text>
        <text class="popup-close" @click="showExchangePopup = false">×</text>
      </view>
      <view class="popup-content">
        <view class="exchange-rate">
          <text class="rate-text">33000金币 = 1元</text>
        </view>
        <view class="exchange-input">
          <text class="input-label">兑换金币</text>
          <view class="input-box">
            <input 
              type="number" 
              v-model="exchangeGold" 
              placeholder="请输入金币数量"
            />
            <text class="unit">金币</text>
          </view>
          <view class="quick-btns">
            <view 
              class="quick-btn" 
              v-for="amt in [33000, 66000, 132000, 330000]"
              :key="amt"
              @click="exchangeGold = amt"
            >
              {{ amt / 33000 }}元
            </view>
          </view>
        </view>
        <view class="exchange-result">
          <text class="result-label">可兑换：</text>
          <text class="result-value">¥{{ (exchangeGold / 33000 || 0).toFixed(2) }}</text>
        </view>
        <view class="exchange-tips">
          <text>当前金币：{{ gold }}，可兑 ¥{{ (gold / 33000).toFixed(2) }}</text>
        </view>
        <view class="exchange-btn-large" @click="doExchange">
          确认兑换
        </view>
      </view>
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import TabBar from '../../components/TabBar.vue'

const gold = ref(0)
const tasks = ref([])
const showExchangePopup = ref(false)
const exchangeGold = ref(33000)

onMounted(() => {
  loadWelfareData()
})

const loadWelfareData = async () => {
  try {
    // TODO: 调用API获取数据
    // const res = await uni.$http.get('/welfare/index')
    // gold.value = res.gold
    // tasks.value = res.tasks
    
    // 模拟数据
    gold.value = 125000
    tasks.value = [
      { id: 1, type: 'sign', name: '每日签到', desc: '随机获得100-500金币', icon: '📅', gold: '100-500', status: 0 },
      { id: 2, type: 'share', name: '分享赚金币', desc: '分享给好友，获得200金币', icon: '📤', gold: '200', status: 0 },
      { id: 3, type: 'invite', name: '邀请好友', desc: '邀请好友注册，获得1000金币', icon: '👥', gold: '1000', status: 0 },
      { id: 4, type: 'ad', name: '看广告', desc: '看视频广告，随机获得50-200金币', icon: '📺', gold: '50-200', status: 0 }
    ]
  } catch (e) {
    console.error(e)
  }
}

const handleTask = (task) => {
  switch (task.type) {
    case 'sign':
      doSign()
      break
    case 'share':
      doShare()
      break
    case 'invite':
      toInvite()
      break
    case 'ad':
      toAd()
      break
  }
}

const doSign = async () => {
  uni.showLoading({ title: '签到中...' })
  try {
    // const res = await uni.$http.post('/welfare/sign')
    uni.showToast({ title: '签到成功！获得200金币', icon: 'success' })
    loadWelfareData()
  } catch (e) {
    console.error(e)
  } finally {
    uni.hideLoading()
  }
}

const doShare = async () => {
  // 分享功能
  uni.showModal({
    title: '分享赚金币',
    content: '分享到微信/朋友圈，获得200金币',
    confirmText: '立即分享',
    success: (res) => {
      if (res.confirm) {
        // 调用分享API
        // uni.$http.post('/welfare/share')
        uni.showToast({ title: '分享成功！获得200金币', icon: 'success' })
        loadWelfareData()
      }
    }
  })
}

const toInvite = () => {
  uni.navigateTo({ url: '/pages/welfare/invite' })
}

const toShare = () => {
  doShare()
}

const toAd = () => {
  // 调用广告
  // uni.$http.get('/welfare/ad')
  uni.showToast({ title: '广告功能开发中', icon: 'none' })
}

const toExchangeExplain = () => {
  uni.showToast({ title: '金币说明开发中', icon: 'none' })
}

const toGoldLogs = () => {
  uni.navigateTo({ url: '/pages/welfare/logs' })
}

const doExchange = async () => {
  if (!exchangeGold.value || exchangeGold.value < 33000) {
    uni.showToast({ title: '最少兑换33000金币', icon: 'none' })
    return
  }
  
  if (exchangeGold.value > gold.value) {
    uni.showToast({ title: '金币不足', icon: 'none' })
    return
  }
  
  uni.showModal({
    title: '确认兑换',
    content: `将兑换 ${exchangeGold.value} 金币为 ¥${(exchangeGold.value / 33000).toFixed(2)}`,
    success: async (res) => {
      if (res.confirm) {
        try {
          // const res = await uni.$http.post('/welfare/exchange', { gold: exchangeGold.value })
          uni.showToast({ title: '兑换成功！', icon: 'success' })
          showExchangePopup.value = false
          loadWelfareData()
        } catch (e) {
          console.error(e)
        }
      }
    }
  })
}
</script>

<style lang="scss" scoped>
.welfare-container {
  padding-bottom: 120rpx;
}

.header {
  background: linear-gradient(135deg, #f39c12, #e67e22);
  padding: 30rpx;
}

.gold-card {
  background: rgba(255,255,255,0.95);
  border-radius: 20rpx;
  padding: 30rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.gold-info {
  .label {
    font-size: 26rpx;
    color: #999;
  }
  
  .gold-value {
    display: block;
    font-size: 56rpx;
    font-weight: bold;
    color: #f39c12;
    margin: 10rpx 0;
  }
  
  .gold-tips {
    font-size: 24rpx;
    color: #27ae60;
  }
}

.exchange-btn {
  background: linear-gradient(135deg, #f39c12, #e67e22);
  color: #fff;
  padding: 16rpx 32rpx;
  border-radius: 30rpx;
  font-size: 26rpx;
}

.quick-tips {
  display: flex;
  justify-content: flex-end;
  margin-top: 16rpx;
  
  .tips-item {
    font-size: 24rpx;
    color: rgba(255,255,255,0.8);
    margin-left: 30rpx;
  }
}

.section {
  background: #fff;
  margin-top: 20rpx;
}

.section-header {
  padding: 30rpx;
  border-bottom: 1rpx solid #f5f5f5;
  
  .title {
    font-size: 32rpx;
    font-weight: bold;
    color: #333;
  }
}

.task-list {
  .task-item {
    padding: 30rpx;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1rpx solid #f5f5f5;
    
    &:last-child {
      border-bottom: none;
    }
  }
  
  .task-left {
    display: flex;
    align-items: center;
    
    .task-icon {
      font-size: 56rpx;
      margin-right: 20rpx;
    }
    
    .task-info {
      display: flex;
      flex-direction: column;
    }
    
    .task-name {
      font-size: 30rpx;
      color: #333;
      font-weight: bold;
    }
    
    .task-desc {
      font-size: 24rpx;
      color: #999;
      margin-top: 6rpx;
    }
  }
  
  .task-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    
    .task-gold {
      font-size: 26rpx;
      color: #f39c12;
      font-weight: bold;
    }
    
    .task-btn {
      margin-top: 10rpx;
      padding: 10rpx 24rpx;
      background: linear-gradient(135deg, #f39c12, #e67e22);
      color: #fff;
      border-radius: 30rpx;
      font-size: 24rpx;
      
      &.disabled {
        background: #ccc;
      }
    }
  }
}

.strategy-list {
  display: flex;
  flex-wrap: wrap;
  padding: 20rpx;
  
  .strategy-item {
    width: 50%;
    padding: 20rpx;
    box-sizing: border-box;
    
    .strategy-icon {
      font-size: 48rpx;
      display: block;
      margin-bottom: 10rpx;
    }
    
    .strategy-name {
      font-size: 28rpx;
      color: #333;
      font-weight: bold;
    }
    
    .strategy-desc {
      font-size: 24rpx;
      color: #999;
      margin-top: 6rpx;
    }
  }
}

.popup-mask {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0,0,0,0.5);
  z-index: 100;
}

.exchange-popup {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: #fff;
  border-radius: 30rpx 30rpx 0 0;
  padding-bottom: env(safe-area-inset-bottom);
  transform: translateY(100%);
  transition: transform 0.3s;
  z-index: 101;
  
  &.show {
    transform: translateY(0);
  }
}

.popup-header {
  padding: 30rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1rpx solid #f5f5f5;
  
  .popup-title {
    font-size: 32rpx;
    font-weight: bold;
    color: #333;
  }
  
  .popup-close {
    font-size: 48rpx;
    color: #999;
    line-height: 1;
  }
}

.popup-content {
  padding: 30rpx;
}

.exchange-rate {
  text-align: center;
  padding: 20rpx;
  
  .rate-text {
    font-size: 28rpx;
    color: #f39c12;
    font-weight: bold;
  }
}

.exchange-input {
  .input-label {
    font-size: 26rpx;
    color: #666;
    margin-bottom: 16rpx;
    display: block;
  }
  
  .input-box {
    display: flex;
    align-items: center;
    border: 2rpx solid #ddd;
    border-radius: 12rpx;
    padding: 20rpx;
    
    input {
      flex: 1;
      font-size: 32rpx;
    }
    
    .unit {
      font-size: 28rpx;
      color: #999;
    }
  }
  
  .quick-btns {
    display: flex;
    gap: 16rpx;
    margin-top: 20rpx;
    
    .quick-btn {
      flex: 1;
      padding: 16rpx;
      background: #f5f5f5;
      border-radius: 8rpx;
      text-align: center;
      font-size: 26rpx;
      color: #666;
    }
  }
}

.exchange-result {
  padding: 30rpx 0;
  display: flex;
  align-items: center;
  
  .result-label {
    font-size: 28rpx;
    color: #666;
  }
  
  .result-value {
    font-size: 36rpx;
    color: #27ae60;
    font-weight: bold;
  }
}

.exchange-tips {
  font-size: 24rpx;
  color: #999;
  margin-bottom: 30rpx;
}

.exchange-btn-large {
  background: linear-gradient(135deg, #f39c12, #e67e22);
  color: #fff;
  padding: 28rpx;
  border-radius: 12rpx;
  text-align: center;
  font-size: 32rpx;
}
</style>
