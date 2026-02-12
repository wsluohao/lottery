<template>
  <view class="profile-container">
    <view class="profile-header">
      <view class="user-card">
        <view class="avatar">👤</view>
        <view class="user-info">
          <text class="nickname">{{ userInfo.nickname || '用户' + userInfo.mobile }}</text>
          <text class="user-id">ID: {{ userInfo.id || '888888' }}</text>
        </view>
        <view class="vip-badge" v-if="userInfo.vip">
          VIP{{ userInfo.vip }}
        </view>
      </view>
      
      <view class="balance-card">
        <view class="balance-item">
          <text class="balance-label">余额</text>
          <text class="balance-value">¥{{ balance }}</text>
        </view>
        <view class="balance-item">
          <text class="balance-label">累计充值</text>
          <text class="balance-value">¥{{ totalDeposit }}</text>
        </view>
        <view class="balance-item">
          <text class="balance-label">累计中奖</text>
          <text class="balance-value">¥{{ totalWin }}</text>
        </view>
      </view>
    </view>
    
    <view class="menu-list">
      <view class="menu-item" @click="toDeposit">
        <view class="menu-left">
          <text class="menu-icon">💳</text>
          <text class="menu-name">充值</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toWithdraw">
        <view class="menu-left">
          <text class="menu-icon">💸</text>
          <text class="menu-name">提现</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toBankCard">
        <view class="menu-left">
          <text class="menu-icon">🏦</text>
          <text class="menu-name">银行卡</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toRecord">
        <view class="menu-left">
          <text class="menu-icon">📋</text>
          <text class="menu-name">投注记录</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toTransaction">
        <view class="menu-left">
          <text class="menu-icon">💰</text>
          <text class="menu-name">交易记录</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toNotice">
        <view class="menu-left">
          <text class="menu-icon">📢</text>
          <text class="menu-name">系统公告</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toService">
        <view class="menu-left">
          <text class="menu-icon">🎧</text>
          <text class="menu-name">在线客服</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
      
      <view class="menu-item" @click="toSetting">
        <view class="menu-left">
          <text class="menu-icon">⚙️</text>
          <text class="menu-name">设置</text>
        </view>
        <text class="menu-arrow">></text>
      </view>
    </view>
    
    <view class="logout-btn" @click="handleLogout">
      退出登录
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import TabBar from '../../components/TabBar.vue'

const userInfo = ref({})
const balance = ref('0.00')
const totalDeposit = ref('0.00')
const totalWin = ref('0.00')

onMounted(() => {
  const stored = uni.getStorageSync('userInfo')
  if (stored) {
    userInfo.value = stored
  }
})

const toDeposit = () => uni.showToast({ title: '充值功能开发中', icon: 'none' })
const toWithdraw = () => uni.showToast({ title: '提现功能开发中', icon: 'none' })
const toBankCard = () => uni.showToast({ title: '银行卡功能开发中', icon: 'none' })
const toRecord = () => uni.navigateTo({ url: '/pages/order/index' })
const toTransaction = () => uni.showToast({ title: '交易记录开发中', icon: 'none' })
const toNotice = () => uni.showToast({ title: '系统公告开发中', icon: 'none' })
const toService = () => uni.showToast({ title: '客服功能开发中', icon: 'none' })
const toSetting = () => uni.showToast({ title: '设置功能开发中', icon: 'none' })

const handleLogout = () => {
  uni.showModal({
    title: '提示',
    content: '确定要退出登录吗？',
    success: (res) => {
      if (res.confirm) {
        uni.removeStorageSync('token')
        uni.removeStorageSync('userInfo')
        uni.reLaunch({ url: '/pages/login/index' })
      }
    }
  })
}
</script>

<style lang="scss" scoped>
.profile-container {
  padding-bottom: 120rpx;
}

.profile-header {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  padding: 30rpx;
}

.user-card {
  display: flex;
  align-items: center;
  margin-bottom: 30rpx;
  
  .avatar {
    width: 100rpx;
    height: 100rpx;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 50rpx;
    margin-right: 20rpx;
  }
  
  .user-info {
    flex: 1;
    
    .nickname {
      font-size: 34rpx;
      color: #fff;
      font-weight: bold;
      display: block;
    }
    
    .user-id {
      font-size: 24rpx;
      color: rgba(255,255,255,0.7);
      margin-top: 8rpx;
    }
  }
  
  .vip-badge {
    background: linear-gradient(135deg, #f1c40f, #f39c12);
    color: #fff;
    padding: 8rpx 20rpx;
    border-radius: 20rpx;
    font-size: 24rpx;
    font-weight: bold;
  }
}

.balance-card {
  background: rgba(255,255,255,0.1);
  border-radius: 16rpx;
  padding: 30rpx;
  display: flex;
  justify-content: space-around;
  
  .balance-item {
    text-align: center;
    
    .balance-label {
      font-size: 24rpx;
      color: rgba(255,255,255,0.7);
      display: block;
    }
    
    .balance-value {
      font-size: 36rpx;
      color: #fff;
      font-weight: bold;
      margin-top: 10rpx;
      display: block;
    }
  }
}

.menu-list {
  background: #fff;
  margin-top: 20rpx;
  
  .menu-item {
    padding: 30rpx;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1rpx solid #f5f5f5;
    
    &:last-child {
      border-bottom: none;
    }
  }
  
  .menu-left {
    display: flex;
    align-items: center;
    
    .menu-icon {
      font-size: 40rpx;
      margin-right: 20rpx;
    }
    
    .menu-name {
      font-size: 30rpx;
      color: #333;
    }
  }
  
  .menu-arrow {
    font-size: 28rpx;
    color: #ccc;
  }
}

.logout-btn {
  margin: 40rpx 30rpx;
  padding: 30rpx;
  background: #fff;
  border-radius: 16rpx;
  text-align: center;
  font-size: 30rpx;
  color: #e74c3c;
}
</style>
