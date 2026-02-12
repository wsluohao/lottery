<template>
  <view class="home-container">
    <!-- 顶部用户信息 -->
    <view class="header">
      <view class="user-info">
        <view class="avatar">👤</view>
        <view class="info">
          <text class="nickname">{{ userInfo.nickname || '用户' + userInfo.mobile }}</text>
          <text class="balance">余额: ¥{{ balance }}</text>
        </view>
      </view>
      <view class="header-actions">
        <view class="action-btn" @click="toDeposit">充值</view>
        <view class="action-btn" @click="toWithdraw">提现</view>
      </view>
    </view>
    
    <!-- 公告 -->
    <view class="notice-bar" v-if="notice">
      <text class="notice-icon">📢</text>
      <text class="notice-text">{{ notice }}</text>
    </view>
    
    <!-- 快捷入口 -->
    <view class="quick-actions">
      <view class="action-item" @click="toRecharge">
        <text class="icon">💳</text>
        <text class="name">充值</text>
      </view>
      <view class="action-item" @click="toWithdraw">
        <text class="icon">💸</text>
        <text class="name">提现</text>
      </view>
      <view class="action-item" @click="toRecord">
        <text class="icon">📋</text>
        <text class="name">记录</text>
      </view>
      <view class="action-item" @click="toService">
        <text class="icon">🎧</text>
        <text class="name">客服</text>
      </view>
    </view>
    
    <!-- 热门彩种 -->
    <view class="section">
      <view class="section-header">
        <text class="title">热门彩种</text>
        <text class="more" @click="toAllLottery">全部 ></text>
      </view>
      <view class="lottery-grid">
        <view 
          class="lottery-item" 
          v-for="item in hotLottery" 
          :key="item.id"
          @click="toBet(item)"
        >
          <text class="lottery-icon">{{ item.icon }}</text>
          <text class="lottery-name">{{ item.name }}</text>
          <text class="lottery-period">第{{ item.period }}期</text>
        </view>
      </view>
    </view>
    
    <!-- 最新开奖 -->
    <view class="section">
      <view class="section-header">
        <text class="title">最新开奖</text>
        <text class="more" @click="toResults">更多 ></text>
      </view>
      <view class="result-list">
        <view 
          class="result-item" 
          v-for="item in latestResults" 
          :key="item.id"
        >
          <view class="result-left">
            <text class="name">{{ item.name }}</text>
            <text class="period">第{{ item.period }}期</text>
          </view>
          <view class="result-right">
            <view class="balls">
              <text class="ball" v-for="(ball, idx) in item.balls" :key="idx">
                {{ ball }}
              </text>
            </view>
            <text class="time">{{ item.time }}</text>
          </view>
        </view>
      </view>
    </view>
    
    <!-- 底部导航 -->
    <TabBar />
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import TabBar from '../../components/TabBar.vue'

const userInfo = ref({})
const balance = ref('0.00')
const notice = ref('欢迎来到旺财彩票，祝您中奖！')
const hotLottery = ref([
  { id: 1, name: '时时彩', icon: '🎲', period: '20260212023' },
  { id: 2, name: 'PK10', icon: '🏎️', period: '745231' },
  { id: 3, name: '快三', icon: '🎯', period: '20260212008' },
  { id: 4, name: '11选5', icon: '🎪', period: '2026021223' },
])
const latestResults = ref([
  { id: 1, name: '时时彩', period: '20260212022', balls: [3, 8, 1, 9, 5], time: '10:30' },
  { id: 2, name: 'PK10', period: '745230', balls: [03, 09, 05, 08, 01, 07, 04, 06, 10, 02], time: '10:28' },
])

onMounted(() => {
  const stored = uni.getStorageSync('userInfo')
  if (stored) userInfo.value = stored
})

const toDeposit = () => uni.showToast({ title: '充值功能开发中', icon: 'none' })
const toWithdraw = () => uni.showToast({ title: '提现功能开发中', icon: 'none' })
const toRecharge = () => uni.showToast({ title: '充值功能开发中', icon: 'none' })
const toRecord = () => uni.navigateTo({ url: '/pages/order/index' })
const toService = () => uni.showToast({ title: '客服功能开发中', icon: 'none' })
const toAllLottery = () => uni.navigateTo({ url: '/pages/lottery/index' })
const toResults = () => uni.showToast({ title: '开奖结果开发中', icon: 'none' })
const toBet = (item) => uni.navigateTo({ url: `/pages/lottery/bet?id=${item.id}&name=${item.name}` })
</script>

<style lang="scss" scoped>
.home-container {
  padding-bottom: 120rpx;
}

.header {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  padding: 30rpx 40rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.user-info {
  display: flex;
  align-items: center;
  
  .avatar {
    width: 80rpx;
    height: 80rpx;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40rpx;
    margin-right: 20rpx;
  }
  
  .info {
    display: flex;
    flex-direction: column;
  }
  
  .nickname {
    font-size: 30rpx;
    color: #fff;
    font-weight: bold;
  }
  
  .balance {
    font-size: 24rpx;
    color: rgba(255,255,255,0.8);
    margin-top: 6rpx;
  }
}

.header-actions {
  display: flex;
  gap: 20rpx;
  
  .action-btn {
    background: rgba(255,255,255,0.2);
    padding: 10rpx 24rpx;
    border-radius: 30rpx;
    font-size: 26rpx;
    color: #fff;
  }
}

.notice-bar {
  background: #fff;
  padding: 20rpx 30rpx;
  display: flex;
  align-items: center;
  
  .notice-icon {
    margin-right: 10rpx;
  }
  
  .notice-text {
    font-size: 26rpx;
    color: #666;
  }
}

.quick-actions {
  background: #fff;
  padding: 30rpx;
  display: flex;
  justify-content: space-around;
  margin-bottom: 20rpx;
  
  .action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    
    .icon {
      font-size: 48rpx;
      margin-bottom: 10rpx;
    }
    
    .name {
      font-size: 24rpx;
      color: #666;
    }
  }
}

.section {
  background: #fff;
  margin-bottom: 20rpx;
}

.section-header {
  padding: 30rpx;
  display: flex;
  justify-content: space-between;
  border-bottom: 1rpx solid #f0f0f0;
  
  .title {
    font-size: 32rpx;
    font-weight: bold;
    color: #333;
  }
  
  .more {
    font-size: 26rpx;
    color: #999;
  }
}

.lottery-grid {
  padding: 20rpx;
  display: flex;
  flex-wrap: wrap;
  gap: 20rpx;
  
  .lottery-item {
    width: calc(50% - 10rpx);
    background: #f8f8f8;
    border-radius: 16rpx;
    padding: 30rpx 20rpx;
    display: flex;
    flex-direction: column;
    align-items: center;
    
    .lottery-icon {
      font-size: 56rpx;
      margin-bottom: 10rpx;
    }
    
    .lottery-name {
      font-size: 28rpx;
      font-weight: bold;
      color: #333;
    }
    
    .lottery-period {
      font-size: 22rpx;
      color: #999;
      margin-top: 6rpx;
    }
  }
}

.result-list {
  .result-item {
    padding: 30rpx;
    border-bottom: 1rpx solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    
    &:last-child {
      border-bottom: none;
    }
  }
  
  .result-left {
    .name {
      font-size: 30rpx;
      font-weight: bold;
      color: #333;
      display: block;
    }
    
    .period {
      font-size: 24rpx;
      color: #999;
      margin-top: 6rpx;
    }
  }
  
  .result-right {
    text-align: right;
    
    .balls {
      display: flex;
      gap: 8rpx;
      justify-content: flex-end;
      
      .ball {
        width: 44rpx;
        height: 44rpx;
        background: #e74c3c;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24rpx;
        font-weight: bold;
      }
    }
    
    .time {
      font-size: 22rpx;
      color: #999;
      margin-top: 10rpx;
      display: block;
    }
  }
}
</style>
