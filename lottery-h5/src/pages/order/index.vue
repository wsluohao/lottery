<template>
  <view class="order-container">
    <view class="order-tabs">
      <view 
        class="tab-item" 
        v-for="(tab, idx) in tabs" 
        :key="idx"
        :class="{ active: activeTab === idx }"
        @click="activeTab = idx"
      >
        {{ tab }}
      </view>
    </view>
    
    <view class="order-list">
      <view 
        class="order-card"
        v-for="order in orderList"
        :key="order.id"
      >
        <view class="order-header">
          <text class="order-no">订单号: {{ order.orderNo }}</text>
          <text class="order-status" :class="order.status">{{ order.statusText }}</text>
        </view>
        
        <view class="order-content">
          <view class="lottery-info">
            <text class="lottery-name">{{ order.lotteryName }}</text>
            <text class="lottery-period">第 {{ order.period }} 期</text>
          </view>
          <view class="bet-info">
            <text class="bet-content">{{ order.content }}</text>
            <text class="bet-amount">¥{{ order.amount }}</text>
          </view>
        </view>
        
        <view class="order-footer">
          <text class="order-time">{{ order.createTime }}</text>
          <view class="order-actions">
            <text class="action-btn" v-if="order.status === 'pending'">撤单</text>
            <text class="action-btn secondary" @click="toDetail(order)">详情</text>
          </view>
        </view>
      </view>
      
      <view class="empty-state" v-if="orderList.length === 0">
        <text class="empty-icon">📋</text>
        <text class="empty-text">暂无订单</text>
      </view>
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref } from 'vue'
import TabBar from '../../components/TabBar.vue'

const activeTab = ref(0)
const tabs = ['全部', '待开奖', '已中奖', '未中奖']

const orderList = ref([
  {
    id: 1,
    orderNo: 'LC2026021200001',
    lotteryName: '重庆时时彩',
    period: '20260212023',
    content: '万位:3,5,8 千位:1,2,6...',
    amount: '20.00',
    status: 'pending',
    statusText: '待开奖',
    createTime: '2026-02-12 10:30:25'
  },
  {
    id: 2,
    orderNo: 'LC2026021200002',
    lotteryName: '江苏快三',
    period: '20260212008',
    content: '三不同号:1,3,5',
    amount: '10.00',
    status: 'won',
    statusText: '已中奖',
    createTime: '2026-02-12 10:28:15'
  },
  {
    id: 3,
    orderNo: 'LC2026021200003',
    lotteryName: '北京PK10',
    period: '745231',
    content: '冠军:大',
    amount: '50.00',
    status: 'lost',
    statusText: '未中奖',
    createTime: '2026-02-12 10:25:30'
  }
])

const toDetail = (order) => {
  uni.showToast({ title: '详情功能开发中', icon: 'none' })
}
</script>

<style lang="scss" scoped>
.order-container {
  padding-bottom: 120rpx;
}

.order-tabs {
  background: #fff;
  display: flex;
  border-bottom: 1rpx solid #eee;
  position: sticky;
  top: 0;
  z-index: 10;
  
  .tab-item {
    flex: 1;
    padding: 24rpx;
    text-align: center;
    font-size: 28rpx;
    color: #666;
    
    &.active {
      color: #e74c3c;
      border-bottom: 4rpx solid #e74c3c;
    }
  }
}

.order-list {
  padding: 20rpx;
}

.order-card {
  background: #fff;
  border-radius: 16rpx;
  padding: 30rpx;
  margin-bottom: 20rpx;
}

.order-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 20rpx;
  
  .order-no {
    font-size: 24rpx;
    color: #999;
  }
  
  .order-status {
    font-size: 26rpx;
    
    &.pending { color: #f39c12; }
    &.won { color: #27ae60; }
    &.lost { color: #999; }
  }
}

.order-content {
  padding: 20rpx 0;
  border-top: 1rpx solid #f5f5f5;
  border-bottom: 1rpx solid #f5f5f5;
  
  .lottery-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 16rpx;
    
    .lottery-name {
      font-size: 30rpx;
      font-weight: bold;
      color: #333;
    }
    
    .lottery-period {
      font-size: 24rpx;
      color: #999;
    }
  }
  
  .bet-content {
    font-size: 26rpx;
    color: #666;
    margin-bottom: 10rpx;
    display: block;
  }
  
  .bet-amount {
    font-size: 32rpx;
    font-weight: bold;
    color: #e74c3c;
  }
}

.order-footer {
  padding-top: 20rpx;
  display: flex;
  justify-content: space-between;
  align-items: center;
  
  .order-time {
    font-size: 24rpx;
    color: #999;
  }
  
  .order-actions {
    display: flex;
    gap: 16rpx;
    
    .action-btn {
      padding: 10rpx 24rpx;
      border: 2rpx solid #e74c3c;
      border-radius: 30rpx;
      font-size: 24rpx;
      color: #e74c3c;
      
      &.secondary {
        border-color: #ddd;
        color: #666;
      }
    }
  }
}

.empty-state {
  text-align: center;
  padding: 100rpx 0;
  
  .empty-icon {
    font-size: 80rpx;
    display: block;
    margin-bottom: 20rpx;
  }
  
  .empty-text {
    font-size: 28rpx;
    color: #999;
  }
}
</style>
